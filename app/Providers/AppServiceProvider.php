<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // superadmin bypasses permission checks, but business-rule guards (e.g. "last superadmin
        // cannot be removed") live in controllers/policies and still apply regardless of this.
        Gate::before(fn ($user, $ability) => $user->hasRole('superadmin') ? true : null);
    }
}
