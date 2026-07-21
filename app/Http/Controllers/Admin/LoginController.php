<?php

namespace App\Http\Controllers\Admin;

use App\Http\ApiRequests\Admin\Auth\LoginApiRequest;
use App\Http\Controllers\Controller;
use App\RestfulApi\Facades\ApiResponce;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __invoke(LoginApiRequest $request)
    {
        if (! Auth::attempt($request->validated())) {
            return ApiResponce::setMessage(__('auth.failed'))->setStatus(401)->response();
        }

        $user = Auth::user();
        $token = $user->createToken($request->header('User_Agent'))->plainTextToken;

        return ApiResponce::setAppends([
            'name' => $user->full_name,
            'token' => $token
        ])->response();

    }
}
