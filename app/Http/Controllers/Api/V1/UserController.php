<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\UserRequests\StoreUserRequest;
use App\Http\Requests\UserRequests\UpdateUserRequest;
use App\Services\UserService;


class UserController extends AbstractCrudController
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(UserService $userService)
    {
        parent::__construct($userService);
    }
    
    public function store(StoreUserRequest $request)
    {
        $user =$this->service->createObj($request->validated());
        return $this->success($user, 'Request completed successfully.', 201);
    }
    
    public function update(UpdateUserRequest $request, string $id)
    {
        $user = $this->service->updateObj($id, $request->validated());
        return $this->success($user, 'Request completed successfully.', 200);
    }

}
