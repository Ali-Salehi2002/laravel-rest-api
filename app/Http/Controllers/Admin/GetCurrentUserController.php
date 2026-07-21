<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\RestfulApi\Facades\ApiResponce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GetCurrentUserController extends Controller
{
    public function __invoke()
    {
        return ApiResponce::setAppends([
            'name' => Auth::user()->full_name
        ])->response();
    }
}
