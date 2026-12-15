<?php

namespace App\Providers;

use App\Models\Module;
use App\Models\Order;
use App\Policies\ModulePolicy;
use App\Policies\OrderPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Module::class, ModulePolicy::class);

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
