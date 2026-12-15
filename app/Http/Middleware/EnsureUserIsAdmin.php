<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            Log::warning('security.admin_access_denied', [
                'user_id' => $user?->id,
                'path' => $request->path(),
                'ip' => $request->ip(),
            ]);
            abort(403, 'Akses terbatas hanya untuk Admin.');
        }

        if (
            $user->hasTwoFactorEnabled()
            && ! $request->session()->get('admin_2fa_verified', false)
            && ! $request->routeIs('admin.2fa.*')
        ) {
            return redirect()->route('admin.2fa.challenge');
        }

        return $next($request);
    }
}
