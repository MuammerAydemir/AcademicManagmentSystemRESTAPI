<?php

namespace App\Services;

use App\Enums\UserTypes;
use App\Models\Role;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\RoleServiceInterface;
use Illuminate\Validation\ValidationException;


class RoleService extends BaseService implements RoleServiceInterface
{
    protected string $model = Role::class;

    public function createObj(array $data){
        if (empty($data)) {
            throw ValidationException::withMessages(['data'=>'The data sent cannot be empty.']);
        }
        $role = Role::create([
            'role' => UserTypes::from($data['role'])
        ]);
        return $role;
    }
    public function updateObj(string $id, array $data){
        if (empty($data)) {
            throw ValidationException::withMessages(['data'=>'The data sent cannot be empty.']);
        }
        $role = Role::findOrFail($id);
        
        $updateData = [];

        if (array_key_exists('role', $data)) {
            $updateData['role'] = UserTypes::from($data['role']);
        }

        $role->update($updateData);
        
        return $role;
    }
}
