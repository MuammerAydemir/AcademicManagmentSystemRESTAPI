<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\StudentRequests\AddCoursesToStudentRequest;
use App\Http\Requests\StudentRequests\StoreStudentRequest;
use App\Http\Requests\StudentRequests\UpdateStudentRequest;
use App\Services\StudentService;
use Illuminate\Http\Request;

class StudentController extends AbstractCrudController
{

    public function __construct(StudentService $studentService)
    {
        parent::__construct($studentService);
    }

    public function store(StoreStudentRequest $request)
    {
        $user = $this->service->createObj($request->validated());
        return $this->success($user, 'Request completed successfully.', 201);
    }

    public function update(UpdateStudentRequest $request, string $id)
    {
        $user = $this->service->updateObj($id, $request->validated());
        return $this->success($user, 'Request completed successfully.', 200);
    }
    public function addCourses(AddCoursesToStudentRequest $request, string $id)
    {
        $this->service->addCoursesToStudent($id, $request->course_ids);

        return $this->success(null, 'Request completed successfully.', 200);
    }
    public function coursesForStudents(string $id)
    {
        $relation = 'courses';
        $courses = $this->service->getRelatedEntitiesByRelation($id, $relation);
        return $this->success($courses, 'Request completed successfully.', 200);
    }
    public function examResultForStudents(string $id)
    {
        $relation = 'exam_results';
        $exam_result = $this->service->getRelatedEntitiesByRelation($id, $relation);
        return $this->success($exam_result, 'Request completed successfully.', 200);
    }
}
