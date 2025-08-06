<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam_Result extends Model
{
    /** @use HasFactory<\Database\Factories\ExamResultsFactory> */
    use HasFactory,HasUlids;
    protected $table ="exam_results";
    protected $fillable=['grade','exam_id','student_id'];
    protected $keyType = 'string';
    public function exam(){
        return $this->belongsTo(Exam::class,'exam_id','id');
    }
    public function student(){
        return $this->belongsTo(Student::class,'student_id','id');
    }
}
