<?php

namespace App\Providers;

use App\Models\Module;
use App\Models\Order;
use App\Models\User;
use App\Policies\ModulePolicy;
use App\Policies\OrderPolicy;
use App\Services\SecurityIncidentService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (isset($_ENV['VERCEL']) || getenv('VERCEL') || $this->app->environment('production')) {
            URL::forceScheme('https');
        }

        if ((isset($_ENV['VERCEL']) || getenv('VERCEL')) && ! file_exists('/tmp/modul-ajar/migrated.lock')) {
            try {
                DB::statement('SELECT pg_advisory_lock(884422)');
                try {
                    if (! Schema::hasTable('modules')) {
                        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
                    } else {
                        if (! Schema::hasTable('stored_files') || ! Schema::hasColumn('users', 'two_factor_secret') || ! Schema::hasTable('security_events')) {
                            Artisan::call('migrate', ['--force' => true]);
                        }
                        if (User::query()->count() === 0) {
                            Artisan::call('db:seed', ['--force' => true]);
                        }
                    }
                    @file_put_contents('/tmp/modul-ajar/migrated.lock', '1');
                } finally {
                    DB::statement('SELECT pg_advisory_unlock(884422)');
                }
            } catch (\Throwable $e) {
                error_log('VERCEL_BOOT_MIGRATE_ERROR: ' . $e->getMessage());
            }
        }

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Module::class, ModulePolicy::class);

        Password::defaults(function () {
            $rule = Password::min(8);

            return $this->app->isProduction()
                ? $rule->letters()->numbers()
                : $rule;
        });

        Event::listen(Lockout::class, function (Lockout $event): void {
            SecurityIncidentService::record(
                'auth.login_lockout',
                'high',
                $event->request->ip(),
                $event->request->path(),
                null,
                [
                    'email' => (string) $event->request->input('email', ''),
                    'user_agent' => substr((string) $event->request->userAgent(), 0, 200),
                ]
            );
        });

        RateLimiter::for('order-create', function (Request $request) {
            return Limit::perMinute(10)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('module-download', function (Request $request) {
            return Limit::perMinute(15)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('catalog-search', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });
    }
}
