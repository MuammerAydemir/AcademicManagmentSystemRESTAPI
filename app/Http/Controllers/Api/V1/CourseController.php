<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\AbstractCrudController;
use App\Http\Requests\CourseRequests\StoreCourseRequest;
use App\Http\Requests\CourseRequests\UpdateCourseRequest;
use App\Services\CourseService;


class CourseController extends AbstractCrudController
{
   public function __construct(CourseService $courseService) {
    parent::__construct($courseService);
   }

   public function store(StoreCourseRequest $request)
    {
        $course =$this->service->createObj($request->validated());
        return $this->success($course, 'Request completed successfully.', 201);
    }
    
    public function update(UpdateCourseRequest $request, string $id)
    {
        $course = $this->service->updateObj($id, $request->validated());
        return $this->success($course, 'Request completed successfully.', 200);
    }
    public function studentsForCourse(string $id)
    {
        $relation='students';
        $students=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($students, 'Request completed successfully.', 200);
    }
    public function professorForCourse(string $id)
    {
        $relation='professor';
        $professors=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($professors, 'Request completed successfully.', 200);
    }
    public function examsForCourse(string $id)
    {
        $relation='exams';
        $exams=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($exams, 'Request completed successfully.', 200);
    }
    public function announcementsForCourse(string $id)
    {
        $relation='announcements';
        $announcements=$this->service->getRelatedEntitiesByRelation($id,$relation);
        return $this->success($announcements, 'Request completed successfully.', 200);
    }
}
