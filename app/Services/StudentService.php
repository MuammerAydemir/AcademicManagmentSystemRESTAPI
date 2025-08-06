<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Student;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\StudentServiceInterface;


class StudentService extends BaseService implements StudentServiceInterface
{
    protected string $model = Student::class;
    public function addCoursesToStudent(string $studentId, array $courseIds): void
    {
        $student = Student::findOrFail($studentId);
        $student->courses()->syncWithoutDetaching($courseIds);
    }
}
