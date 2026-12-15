<?php

namespace App\Http\Middleware;

use App\Services\SecurityIncidentService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifySessionIntegrity
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        $session = $request->session();

        // 1. Check global session revocation version (Panic Revoke / Password Change)
        $sessionVersion = $session->get('auth_token_version');
        $currentVersion = (int) ($user->session_token_version ?? 1);

        if ($sessionVersion !== null && (int) $sessionVersion !== $currentVersion) {
            SecurityIncidentService::record(
                'identity.session_revoked',
                'high',
                $request->ip(),
                $request->path(),
                $user->id,
                ['reason' => 'session_token_version_mismatch'],
                false
            );

            Auth::guard('web')->logout();
            $session->invalidate();
            $session->regenerateToken();

            return redirect()->route('login')->with('status', 'Sesi Anda telah dicabut demi keamanan. Silakan masuk kembali.');
        }

        // Bind version on first authenticated request if not yet bound
        if ($sessionVersion === null) {
            $session->put('auth_token_version', $currentVersion);
        }

        // 2. Detect abrupt User-Agent mutation mid-session (stolen cookie replay indicator)
        $uaHash = hash('sha256', (string) $request->userAgent());
        $boundUa = $session->get('auth_ua_hash');

        if ($boundUa !== null && ! hash_equals((string) $boundUa, $uaHash)) {
            SecurityIncidentService::record(
                'identity.session_hijack_suspected',
                'critical',
                $request->ip(),
                $request->path(),
                $user->id,
                ['reason' => 'user_agent_mismatch']
            );

            Auth::guard('web')->logout();
            $session->invalidate();
            $session->regenerateToken();

            return redirect()->route('login')->with('status', 'Aktivitas sesi tidak biasa terdeteksi. Demi keamanan, silakan masuk kembali.');
        }

        if ($boundUa === null) {
            $session->put('auth_ua_hash', $uaHash);
        }

        return $next($request);
    }
}
