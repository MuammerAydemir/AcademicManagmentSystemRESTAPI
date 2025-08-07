<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\StudentController;
use App\Http\Controllers\Api\V1\ProfessorController;
use App\Http\Controllers\Api\V1\DepartmentController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\ExamController;
use App\Http\Controllers\Api\V1\ExamResultController;
use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    // ROLES
    Route::prefix('roles')->group(function () {
        Route::get('/', [RoleController::class, 'index']);
        Route::post('/', [RoleController::class, 'store']);
        Route::get('/{id}', [RoleController::class, 'show']);
        Route::put('/{id}', [RoleController::class, 'update']);
        Route::delete('/{id}', [RoleController::class, 'destroy']);
        Route::get('/{id}/users', [RoleController::class, 'usersForRole']);
    });
    //USERS
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
    });
    // DEPARTMENTS
    Route::prefix('departments')->group(function () {
        Route::get('/', [DepartmentController::class, 'index']);
        Route::post('/', [DepartmentController::class, 'store']);
        Route::get('/{id}', [DepartmentController::class, 'show']);
        Route::put('/{id}', [DepartmentController::class, 'update']);
        Route::delete('/{id}', [DepartmentController::class, 'destroy']);
        Route::get('/{id}/courses', [DepartmentController::class, 'coursesForDepartment']);
    });
    // STUDENTS
    Route::prefix('students')->group(function () {
        Route::get('/', [StudentController::class, 'index']);
        Route::post('/', [StudentController::class, 'store']);
        Route::get('/{id}', [StudentController::class, 'show']);
        Route::put('/{id}', [StudentController::class, 'update']);
        Route::delete('/{id}', [StudentController::class, 'destroy']);
        Route::post('/{id}/courses', [StudentController::class, 'addCourses']);
        Route::get('/{id}/courses', [StudentController::class, 'coursesForStudents']);
        Route::get('/{id}/exam-results', [StudentController::class, 'examResultForStudents']);
    });

    // PROFESSORS
    Route::prefix('professors')->group(function () {
        Route::get('/', [ProfessorController::class, 'index']);
        Route::post('/', [ProfessorController::class, 'store']);
        Route::get('/{id}', [ProfessorController::class, 'show']);
        Route::put('/{id}', [ProfessorController::class, 'update']);
        Route::delete('/{id}', [ProfessorController::class, 'destroy']);
        Route::get('/{id}/courses', [ProfessorController::class, 'coursesForProfessor']);
    });

    // COURSES
    Route::prefix('courses')->group(function () {
        Route::get('/', [CourseController::class, 'index']);
        Route::post('/', [CourseController::class, 'store']);
        Route::get('/{id}', [CourseController::class, 'show']);
        Route::put('/{id}', [CourseController::class, 'update']);
        Route::delete('/{id}', [CourseController::class, 'destroy']);
        Route::get('/{id}/students', [CourseController::class, 'studentsForCourse']);
        Route::get('/{id}/professor', [CourseController::class, 'professorForCourse']);
        Route::get('/{id}/announcements', [CourseController::class, 'announcementsForCourse']);
        Route::get('/{id}/exams', [CourseController::class, 'examsForCourse']);
    });

    // EXAMS
    Route::prefix('exams')->group(function () {
        Route::get('/', [ExamController::class, 'index']);
        Route::post('/', [ExamController::class, 'store']);
        Route::get('/{id}', [ExamController::class, 'show']);
        Route::put('/{id}', [ExamController::class, 'update']);
        Route::delete('/{id}', [ExamController::class, 'destroy']);
        Route::get('/{id}/results', [ExamController::class, 'resultsForExam']);
    });

    // EXAM RESULTS
    Route::prefix('exam-results')->group(function () {
        Route::get('/', [ExamResultController::class, 'index']);
        Route::post('/', [ExamResultController::class, 'store']);
        Route::get('/{id}', [ExamResultController::class, 'show']);
        Route::put('/{id}', [ExamResultController::class, 'update']);
        Route::delete('/{id}', [ExamResultController::class, 'destroy']);
    });

    // ANNOUNCEMENTS
    Route::prefix('announcements')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index']);
        Route::post('/', [AnnouncementController::class, 'store']);
        Route::get('/{id}', [AnnouncementController::class, 'show']);
        Route::put('/{id}', [AnnouncementController::class, 'update']);
        Route::delete('/{id}', [AnnouncementController::class, 'destroy']);
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});
