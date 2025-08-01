<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam_Results extends Model
{
    /** @use HasFactory<\Database\Factories\ExamResultsFactory> */
    use HasFactory;
    protected $table ="exam_results";
    protected $fillable=[];
}
