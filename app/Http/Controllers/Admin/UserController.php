<?php

namespace App\Http\Controllers\Admin;

use App\Http\ApiRequests\Admin\User\UserDeleteApiRequest;
use App\Http\ApiRequests\Admin\User\UserIndexApiRequest;
use App\Http\ApiRequests\Admin\User\UserShowApiRequest;
use App\Http\ApiRequests\Admin\User\UserStoreApiRequest;
use App\Http\ApiRequests\Admin\User\UserUpdateApiRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\User\UserDetailApiResource;
use App\Http\Resources\Admin\User\UsersListApiResource;
use App\Models\User;
use App\RestfulApi\Facades\ApiResponce;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{

    public function __construct(private UserService $userService)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(UserIndexApiRequest $request)
    {
        $result = $this->userService->getAllUsers($request->all());

        if(!$result->ok)
            return ApiResponce::setMessage('somthing went erong!')->setStatus(500)->response();

        return ApiResponce::setData(UsersListApiResource::collection($result->data)->resource)->response();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreApiRequest $request)
    {

            $result = $this->userService->registerUser($request->validated());

            if(!$result->ok)
                return ApiResponce::setMessage('User creation failed')->setStatus(500)->response();

            return ApiResponce::setMessage('user created successfully')->setData($result->data)->response();

    }

    /**
     * Display the specified resource.
     */
    public function show(UserShowApiRequest $request , User $user)
    {
        $result = $this->userService->getUserInfo($user);

        if(!$result->ok)
            return ApiResponce::setMessage('somthing went erong!')->setStatus(500)->response();

        return ApiResponce::setData(new UserDetailApiResource($result->data))->response();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateApiRequest $request, User $user)
    {
        $result = $this->userService->updateUser($request->validated() , $user);

        if(!$result->ok)
            return ApiResponce::setMessage('User creation failed')->setStatus(500)->response();

        return ApiResponce::setMessage('user updated successfully')->setData($result->data)->response();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserDeleteApiRequest $request , User $user)
    {
        $result = $this->userService->deleteUser($user);

        if(!$result->ok)
            return ApiResponce::setMessage('User creation failed')->setStatus(500)->response();

        return ApiResponce::setMessage('user deleted successfully')->response();
    }
}
