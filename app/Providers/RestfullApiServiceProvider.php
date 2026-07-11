<?php

namespace App\Providers;

use App\RestfulApi\ApiResponse;
use Illuminate\Support\ServiceProvider;

class RestfullApiServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind('apiResponse' , function(){
            return new ApiResponse();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
