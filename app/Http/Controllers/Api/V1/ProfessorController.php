<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\ProfessorRequests\StoreProfessorRequest;
use App\Http\Requests\ProfessorRequests\UpdateProfessorRequest;
use App\Services\ProfessorService;

class ProfessorController extends AbstractCrudController
{
    public function __construct(ProfessorService $professorService)
    {
        parent::__construct($professorService);
    }

    public function store(StoreProfessorRequest $request)
    {
        $professor = $this->service->createObj($request->validated());
        return $this->success($professor, 'Request completed successfully.', 201);
    }

    public function update(UpdateProfessorRequest $request, string $id)
    {
        $professor = $this->service->updateObj($id, $request->validated());
        return $this->success($professor, 'Request completed successfully.', 200);
    }
    public function coursesForProfessor(string $id)
    {
        $relation='courses';
        $users=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($users, 'Request completed successfully.', 200);
    }
   
}
