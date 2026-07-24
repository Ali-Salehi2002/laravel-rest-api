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
        Permission::with('roles')->each(function ($permission) {
            Gate::define($permission->name , function ($user) use ($permission){
                return !!$permission->roles->intersect($user->roles)->count();
            });
        });
    }
}
