<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\RestfulApi\Facades\ApiResponce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function __invoke()
    {
        Auth::user()->currentAccessToken()->delete();

        return ApiResponce::setMessage('logout successfully')->response();
    }
}
