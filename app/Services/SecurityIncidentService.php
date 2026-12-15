<?php

namespace App\Services;

use App\Models\BlockedIp;
use App\Models\SecurityEvent;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SecurityIncidentService
{
    private const STRIKE_THRESHOLD = 5;
    private const STRIKE_WINDOW_MINUTES = 10;
    private const AUTO_BAN_MINUTES = 60;

    public static function isIpBlocked(?string $ip): bool
    {
        if (! filled($ip)) {
            return false;
        }

        $cacheKey = 'ips:blocked:' . sha1($ip);
        $cached = Cache::get($cacheKey);
        if ($cached === true) {
            return true;
        }
        if ($cached === false) {
            return false;
        }

        try {
            if (! Schema::hasTable('blocked_ips')) {
                return false;
            }

            $record = BlockedIp::query()->find($ip);
            $active = $record !== null && $record->isActive();
            Cache::put($cacheKey, $active, now()->addSeconds(45));

            return $active;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Record a SIEM event and run the automated SOAR Adaptive IPS playbook.
     *
     * @param  array<string, mixed>  $context
     */
    public static function record(
        string $type,
        string $severity,
        ?string $ip,
        ?string $path = null,
        ?int $userId = null,
        array $context = [],
        bool $countAsStrike = true
    ): void {
        Log::warning('siem.' . $type, array_merge([
            'severity' => $severity,
            'ip' => $ip,
            'path' => $path,
            'user_id' => $userId,
        ], $context));

        try {
            if (! Schema::hasTable('security_events')) {
                return;
            }

            SecurityEvent::query()->create([
                'type' => $type,
                'severity' => $severity,
                'ip' => $ip,
                'user_id' => $userId,
                'path' => $path ? substr($path, 0, 255) : null,
                'details' => $context ? json_encode($context, JSON_UNESCAPED_SLASHES) : null,
                'created_at' => now(),
            ]);

            if ($countAsStrike && filled($ip)) {
                $recentStrikes = SecurityEvent::query()
                    ->where('ip', $ip)
                    ->whereIn('severity', ['warning', 'high', 'critical'])
                    ->where('created_at', '>=', now()->subMinutes(self::STRIKE_WINDOW_MINUTES))
                    ->count();

                if ($recentStrikes >= self::STRIKE_THRESHOLD) {
                    self::blockIp(
                        $ip,
                        'SOAR Auto-Ban: ' . $recentStrikes . ' pelanggaran keamanan dalam ' . self::STRIKE_WINDOW_MINUTES . ' menit (' . $type . ')',
                        self::AUTO_BAN_MINUTES,
                        $recentStrikes
                    );
                }
            }
        } catch (\Throwable) {
            // Never break app flow if SIEM table isn't migrated yet.
        }
    }

    public static function blockIp(string $ip, string $reason, int $minutes = 60, int $strikes = 1): void
    {
        BlockedIp::query()->updateOrCreate(
            ['ip' => $ip],
            [
                'reason' => substr($reason, 0, 255),
                'strike_count' => $strikes,
                'blocked_until' => now()->addMinutes($minutes),
            ]
        );

        Cache::put('ips:blocked:' . sha1($ip), true, now()->addMinutes($minutes));
    }

    public static function unblockIp(string $ip): void
    {
        BlockedIp::query()->where('ip', $ip)->delete();
        Cache::forget('ips:blocked:' . sha1($ip));
    }
}
