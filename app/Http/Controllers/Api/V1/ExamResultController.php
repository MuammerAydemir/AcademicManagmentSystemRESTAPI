<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Services\Exam_ResultService;
use App\Http\Requests\Exam_ResultRequests\StoreExam_ResultRequest;
use App\Http\Requests\Exam_ResultRequests\UpdateExam_ResultRequest;

class ExamResultController extends AbstractCrudController
{
    public function __construct(Exam_ResultService $exam_resultservice)
    {
        parent::__construct($exam_resultservice);
    }

     public function store(StoreExam_ResultRequest $request)
    {
        $exam_result = $this->service->createObj($request->validated());
        return $this->success($exam_result, 'Request completed successfully.', 201);
    }

    public function update(UpdateExam_ResultRequest $request, string $id)
    {
        $exam_result = $this->service->updateObj($id, $request->validated());
        return $this->success($exam_result, 'Request completed successfully.', 200);
    }
}