<?php
namespace App\Services;

use App\Models\Exam_Result;
use App\Services\Abstracts\BaseService;
use App\Services\Contracts\Exam_ResultServiceInterface;



class Exam_ResultService extends BaseService implements Exam_ResultServiceInterface
{
    protected string $model = Exam_Result::class;
}