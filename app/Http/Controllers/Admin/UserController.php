<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\User\UserDetailApiResource;
use App\Http\Resources\Admin\User\UsersListApiResource;
use App\Models\User;
use App\RestfulApi\Facades\ApiResponce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use NunoMaduro\Collision\Adapters\Laravel\ExceptionHandler;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $usersQuery = User::query();
        if($request->has('email'))
            $usersQuery->where('email', 'like', '%' . $request->email . '%');

        $users = $usersQuery->paginate();
        return UsersListApiResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => ['required', 'string', 'min:1', 'max:255'],
                'last_name' => ['required', 'string', 'min:1', 'max:255'],
                'email' => ['required', 'email', 'unique:users,email', 'max:255'],
                'password' => ['required', 'string', 'min:8', 'max:255'],
            ]);
    
            if ($validator->fails())
                return response()->json([
                    'errors' => $validator->errors()    
                ], 422);
    
            $inputs = $validator->validated();
            $inputs['password'] = Hash::make($inputs['password']);
            $user = User::create($inputs);
        }catch(\Throwable $th){
            app()[ExceptionHandler::class]->report($th);

            return ApiResponce::setMessage('User creation failed')->setStatus(500)->response();
        }

        return ApiResponce::setMessage('user created successfully')->setData($user)->response();

    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserDetailApiResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => ['required', 'string', 'min:1', 'max:255'],
                'last_name' => ['required', 'string', 'min:1', 'max:255'],
                'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id), 'max:255'],
                'password' => ['nullable', 'string', 'min:8', 'max:255'],
            ]);
    
            if ($validator->fails())
                return response()->json([
                    'errors' => $validator->errors()    
                ], 422);
    
            $inputs = $validator->validated();
            if($request->has('password'))
            $inputs['password'] = Hash::make($inputs['password']);
            $user->update($inputs);
        }catch(\Throwable $th){
            app()[ExceptionHandler::class]->report($th);
            return response()->json([
                'message' => 'User creation failed',
            ], 500);
        }

        return response()->json([
            'message' => 'User updated successfully',
            'data' => $user
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();
        }catch(\Throwable $th){
            app()[ExceptionHandler::class]->report($th);
            return response()->json([
                'message' => 'User deletion failed',
            ], 500);
        }
        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    private function apiResponse($message = null, $data = null, $status = 200)
    {
        $body = [];
        if($message) $body['message'] = $message;
        if($data) $body['data'] = $data;
        return response()->json($body, $status);
    }
}
