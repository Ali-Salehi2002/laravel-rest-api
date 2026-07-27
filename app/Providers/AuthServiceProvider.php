<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::before(function ($user, string $ability) {
            $permission = Permission::with('roles')->firstWhere('name', $ability);

            if (! $permission) {
                return null; // not a permission-based ability, let other gates handle it
            }

            return $permission->roles->intersect($user->roles)->count() > 0 ? true : null;
        });
    }
}
