<?php

namespace App\RestfulApi\Facades;

use Illuminate\Support\Facades\Facade;
use Override;

class ApiResponce extends Facade
{

    protected static function getFacadeAccessor()
    {
        return 'apiResponse';
    }
}