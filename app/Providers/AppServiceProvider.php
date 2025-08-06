<?php

namespace App\Providers;

use App\Services\AnnouncementService;
use App\Services\Contracts\AnnouncementServiceInterface;
use App\Services\Contracts\CourseServiceInterface;
use App\Services\Contracts\DepartmentServiceInterface;
use App\Services\Contracts\Exam_ResultServiceInterface;
use App\Services\Contracts\ExamServiceInterface;
use App\Services\Contracts\ProfessorServiceInterface;
use App\Services\Contracts\RoleServiceInterface;
use App\Services\Contracts\StudentServiceInterface;
use App\Services\Contracts\UserServiceInterface;
use App\Services\CourseService;
use App\Services\DepartmentService;
use App\Services\Exam_ResultService;
use App\Services\ExamService;
use App\Services\ProfessorService;
use App\Services\RoleService;
use App\Services\StudentService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(RoleServiceInterface::class, RoleService::class);
        $this->app->bind(Exam_ResultServiceInterface::class, Exam_ResultService::class);
        $this->app->bind(DepartmentServiceInterface::class, DepartmentService::class);
        $this->app->bind(StudentServiceInterface::class, StudentService::class);
        $this->app->bind(ProfessorServiceInterface::class, ProfessorService::class);
        $this->app->bind(ExamServiceInterface::class, ExamService::class);
        $this->app->bind(CourseServiceInterface::class, CourseService::class);
        $this->app->bind(AnnouncementServiceInterface::class, AnnouncementService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
