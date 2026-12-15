<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedIp;
use App\Models\SecurityEvent;
use App\Services\SecurityIncidentService;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function __construct(
        private readonly TotpService $totp
    ) {}

    public function showSetup(Request $request): View
    {
        $user = $request->user();
        $pendingSecret = null;
        $otpauthUri = null;

        if (! $user->hasTwoFactorEnabled()) {
            $pendingSecret = (string) $request->session()->get('pending_admin_2fa_secret', '');
            if ($pendingSecret === '') {
                $pendingSecret = $this->totp->generateSecret();
                $request->session()->put('pending_admin_2fa_secret', $pendingSecret);
            }
            $otpauthUri = $this->totp->provisioningUri('Pustaka Bahan Ajar', $user->email, $pendingSecret);
        }

        $recentEvents = SecurityEvent::query()
            ->latest('created_at')
            ->take(15)
            ->get();

        $alertsLast24h = SecurityEvent::query()
            ->where('created_at', '>=', now()->subDay())
            ->count();

        $blockedIps = BlockedIp::query()
            ->where('blocked_until', '>', now())
            ->latest('updated_at')
            ->get();

        return view('admin.security.two-factor', [
            'enabled' => $user->hasTwoFactorEnabled(),
            'confirmedAt' => $user->two_factor_confirmed_at,
            'pendingSecret' => $pendingSecret,
            'otpauthUri' => $otpauthUri,
            'recentEvents' => $recentEvents,
            'alertsLast24h' => $alertsLast24h,
            'blockedIps' => $blockedIps,
        ]);
    }

    public function revokeAllSessions(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->session_token_version = ((int) ($user->session_token_version ?? 1)) + 1;
        $user->save();

        // Keep the current admin browser session valid while revoking every other session globally
        $request->session()->put('auth_token_version', $user->session_token_version);
        $request->session()->regenerate();

        SecurityIncidentService::record(
            'identity.panic_revoke_sessions',
            'info',
            $request->ip(),
            $request->path(),
            $user->id,
            ['new_version' => $user->session_token_version],
            false
        );

        return redirect()
            ->route('admin.security.2fa')
            ->with('status', 'Seluruh sesi login lain pada akun Admin telah dicabut secara otomatis.');
    }

    public function unblockIp(Request $request): RedirectResponse
    {
        $request->validate([
            'ip' => ['required', 'string', 'max:64'],
        ]);

        $ip = $request->string('ip')->toString();
        SecurityIncidentService::unblockIp($ip);

        SecurityIncidentService::record(
            'soar.ip_unblocked',
            'info',
            $request->ip(),
            $request->path(),
            $request->user()?->id,
            ['unblocked_ip' => $ip],
            false
        );

        return redirect()
            ->route('admin.security.2fa')
            ->with('status', 'Blokir IP ' . $ip . ' berhasil dicabut.');
    }

    public function enable(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ], [
            'code.regex' => 'Kode OTP harus berupa 6 digit angka dari aplikasi Authenticator.',
        ]);

        $user = $request->user();
        $pendingSecret = (string) $request->session()->get('pending_admin_2fa_secret', '');

        if ($pendingSecret === '' || ! $this->totp->verify($pendingSecret, $request->string('code')->toString())) {
            Log::warning('security.admin_2fa_enable_failed', [
                'admin_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            return back()->withErrors(['code' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Coba kode terbaru dari Authenticator.']);
        }

        $user->two_factor_secret = $pendingSecret;
        $user->two_factor_confirmed_at = now();
        $user->save();

        $request->session()->forget('pending_admin_2fa_secret');
        $request->session()->put('admin_2fa_verified', true);
        $request->session()->regenerate();

        Log::info('audit.admin_2fa_enabled', [
            'admin_id' => $user->id,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.security.2fa')
            ->with('status', '2FA Authenticator berhasil diaktifkan! Setiap login Admin kini wajib memasukkan kode OTP 6 digit.');
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ]);

        $user = $request->user();

        if (! Hash::check($request->string('current_password')->toString(), $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
        }

        if (! $user->hasTwoFactorEnabled() || ! $this->totp->verify((string) $user->two_factor_secret, $request->string('code')->toString())) {
            return back()->withErrors(['code' => 'Kode OTP tidak valid.']);
        }

        $user->two_factor_secret = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        $request->session()->forget('admin_2fa_verified');

        Log::warning('audit.admin_2fa_disabled', [
            'admin_id' => $user->id,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.security.2fa')
            ->with('status', '2FA Authenticator telah dinonaktifkan.');
    }

    public function showChallenge(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasTwoFactorEnabled() || $request->session()->get('admin_2fa_verified', false)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.security.challenge');
    }

    public function verifyChallenge(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ], [
            'code.regex' => 'Masukkan 6 digit kode OTP dari aplikasi Authenticator.',
        ]);

        $user = $request->user();

        if (! $user->hasTwoFactorEnabled() || ! $this->totp->verify((string) $user->two_factor_secret, $request->string('code')->toString())) {
            Log::warning('security.admin_2fa_challenge_failed', [
                'admin_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            return back()->withErrors(['code' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        $request->session()->put('admin_2fa_verified', true);
        $request->session()->regenerate();

        Log::info('audit.admin_2fa_verified', [
            'admin_id' => $user->id,
            'ip' => $request->ip(),
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }
}
