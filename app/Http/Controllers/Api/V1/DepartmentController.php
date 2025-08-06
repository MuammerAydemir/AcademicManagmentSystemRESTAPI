<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\DepartmentRequest;
use App\Services\DepartmentService;

class DepartmentController extends AbstractCrudController
{
    public function __construct(DepartmentService $departmentService)
    {
        parent::__construct($departmentService);
    }
    public function store(DepartmentRequest $request)
    {
        $deparment = $this->service->createObj($request->validated());
        return $this->success($deparment, 'Request completed successfully.', 201);
    }

    public function update(DepartmentRequest $request, string $id)
    {
        $deparment = $this->service->updateObj($id, $request->validated());
        return $this->success($deparment, 'Request completed successfully.', 200);
    }
    public function coursesForDepartment(string $id)
    {
        $relation='courses';
        $courses=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($courses, 'Request completed successfully.', 200);
    }
   
}