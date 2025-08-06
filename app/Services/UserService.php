<?php

namespace App\Services;

use App\Models\User;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\UserServiceInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService extends BaseService implements UserServiceInterface
{
    protected string $model = User::class;
    public function createObj(array $data){
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }
    public function updateObj(string $id, array $data){
        if (empty($data)) {
            throw ValidationException::withMessages(['data'=>'The data sent cannot be empty.']);
        }
        $user = User::findOrFail($id);
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        return $user;
    }

}