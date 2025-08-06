<?php
namespace App\Services;

use App\Models\Course;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\CourseServiceInterface;



class CourseService extends BaseService implements CourseServiceInterface
{
    protected string $model = Course::class;
}