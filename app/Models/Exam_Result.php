<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam_Result extends Model
{
    /** @use HasFactory<\Database\Factories\ExamResultsFactory> */
    use HasFactory;
    protected $table ="exam_results";
    protected $fillable=['grade','exam_id','student_id'];
    public function exam(){
        return $this->belongsTo(Exam::class,'exam_id','id');
    }
    public function student(){
        return $this->belongsTo(Student::class,'student_id','id');
    }
}
