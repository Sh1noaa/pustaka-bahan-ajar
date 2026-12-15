<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class WebApplicationFirewall
{
    /**
     * Sensitive paths and exploit probes that must always be blocked at the application perimeter.
     *
     * @var list<string>
     */
    private const BLOCKED_PATH_PATTERNS = [
        '#(?:^|/)\.(?:env|git|htaccess|htpasswd|svn|DS_Store)#i',
        '#(?:\.\./|\.\.\\\\|%2e%2e)#i',
        '#(?:wp-login\.php|wp-admin|xmlrpc\.php|phpmyadmin|pma|adminer\.php)#i',
        '#\.(?:sql|bak|old|orig|swp|phar|phtml)$#i',
        '#%00#i',
    ];

    /**
     * High-confidence SQLi / XSS / command-injection probe signatures in query strings.
     *
     * @var list<string>
     */
    private const BLOCKED_QUERY_PATTERNS = [
        '#(?:union\s+all\s+select|union\s+select|information_schema|sleep\(\s*\d+\s*\)|benchmark\(\s*\d+)#i',
        '#(?:<\s*script\b|javascript\s*:|onerror\s*=|onload\s*=|document\.cookie)#i',
        '#(?:/etc/passwd|cmd\.exe|base64_decode\s*\()#i',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $rawUri = rawurldecode($request->getRequestUri());
        $path = '/' . ltrim($request->path(), '/');
        $query = rawurldecode((string) $request->getQueryString());

        foreach (self::BLOCKED_PATH_PATTERNS as $pattern) {
            if (preg_match($pattern, $path) || preg_match($pattern, $rawUri)) {
                $this->blockAndLog($request, 'blocked_path_probe', $pattern);
            }
        }

        if ($query !== '') {
            foreach (self::BLOCKED_QUERY_PATTERNS as $pattern) {
                if (preg_match($pattern, $query)) {
                    $this->blockAndLog($request, 'blocked_query_probe', $pattern);
                }
            }
        }

        return $next($request);
    }

    private function blockAndLog(Request $request, string $reason, string $rule): never
    {
        Log::warning('security.waf_blocked', [
            'reason' => $reason,
            'rule' => $rule,
            'method' => $request->method(),
            'path' => $request->path(),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 200),
        ]);

        abort(403, 'Permintaan diblokir oleh sistem keamanan.');
    }
}
