<?php

namespace App\Http\Controllers\Admin;

use App\Http\ApiRequests\Admin\AccessLevel\AssignRolesToUserApiRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\RestfulApi\Facades\ApiResponce;
use App\Services\AccessLevelService;

class AssignRolesToUserController extends Controller
{

    public function __construct(public AccessLevelService $service)
    {
        
    }

    public function __invoke(AssignRolesToUserApiRequest $request , User $user)
    {
        $result = $this->service->assignRolesToUser($user , $request->validated()['roles']);

        if(!$result->ok)
            return ApiResponce::setMessage('failed')->setStatus(500)->response();

        return ApiResponce::response();
    }
}
