<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\ExamRequest\StoreExamRequest;
use App\Http\Requests\ExamRequest\UpdateExamRequest;
use App\Services\ExamService;

class ExamController extends AbstractCrudController
{
    public function __construct(ExamService $exam_service) {
        parent::__construct($exam_service);
    }
    public function store(StoreExamRequest $request)
    {
        $exam = $this->service->createObj($request->validated());
        return $this->success($exam, 'Request completed successfully.', 201);
    }

    public function update(UpdateExamRequest $request, string $id)
    {
        $exam = $this->service->updateObj($id, $request->validated());
        return $this->success($exam, 'Request completed successfully.', 200);
    }
    public function resultsForExam(string $id)
    {
        $relation='exam_results';
        $results=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($results, 'Request completed successfully.', 200);
    }
}
