<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bootstrap 5 pagination
        Paginator::useBootstrapFive();

        // Administrator permissions
        Gate::define('access-admin', function (User $user) {
            return $user->role === 'admin' && $user->is_active;
        });

        // Student and staff permissions
        Gate::define('access-user', function (User $user) {
            return in_array($user->role, ['student', 'staff'], true)
                && $user->is_active;
        });
    }
}
