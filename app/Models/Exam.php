<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    /** @use HasFactory<\Database\Factories\ExamsFactory> */
    use HasFactory;
    
    protected $table ="exams";
    protected $fillable=['type','date_time','course_id'];

    public function course(){
        return $this->belongsTo(Course::class,'course_id','id');
    }
    public function exam_results(){
        return $this->hasMany(Exam_Result::class,'exam_id','id');
    }
}
