<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use App\Support\BranchContext;
use App\Support\ModuleRegistry;
use App\Support\SettingsManager;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModuleRegistry::class);
        $this->app->singleton(SettingsManager::class);
        $this->app->singleton(BranchContext::class);
    }

    public function boot(): void
    {
        // Prevent N+1 lazy loading bugs during development & testing
        Model::preventLazyLoading(! $this->app->isProduction());

        // Super Admin always has full authorization across all gates/policies
        Gate::before(static function (User $user, string $ability): ?bool {
            if ($user->is_active && $user->hasRole('Super Admin')) {
                return true;
            }

            return null;
        });

        RateLimiter::for('public-contact', static function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?: 'guest');
        });

        RateLimiter::for('public-result-lookup', static function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?: 'guest');
        });

        RateLimiter::for('public-admission', static function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() ?: 'guest');
        });

        RateLimiter::for('public-donation', static function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip() ?: 'guest');
        });
    }
}
