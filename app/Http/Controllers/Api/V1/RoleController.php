<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\RoleRequest;

use App\Services\RoleService;

class RoleController extends AbstractCrudController
{
    public function __construct(RoleService $roleService)
    {
        parent::__construct($roleService);
    }

    public function store(RoleRequest $request)
    {
        $role = $this->service->createObj($request->validated());
        return $this->success($role, 'Request completed successfully.', 201);
    }

    public function update(RoleRequest $request, string $id)
    {
        $role = $this->service->updateObj($id, $request->validated());
        return $this->success($role, 'Request completed successfully.', 200);
    }
    public function usersForRole(string $id)
    {
        $relation='users';
        $users=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($users, 'Request completed successfully.', 200);
    }
   
}
