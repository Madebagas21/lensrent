<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-items', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-admin-dashboard', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('staff-dashboard', function (User $user) {
            return $user->role === 'staff';
        });

        Gate::define('manage-payments', function (User $user) {
            return in_array($user->role, ['admin', 'staff'], true);
        });

        Gate::define('customer-actions', function (User $user) {
            return $user->role === 'customer';
        });
    }
}
