<?php
namespace App\Services;

use App\Models\Department;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\RoleServiceInterface;


class DepartmentService extends BaseService implements RoleServiceInterface
{
    protected string $model = Department::class;

}