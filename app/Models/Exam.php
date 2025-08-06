<?php

namespace App\Models;

use App\Enums\ExamTypes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    /** @use HasFactory<\Database\Factories\ExamsFactory> */
    use HasFactory,HasUlids;
    
    protected $table ="exams";
    protected $fillable=['type','date_time','course_id'];
    protected $keyType = 'string';
    protected $casts=[
        'type'=>ExamTypes::class,
    ];
    public function course(){
        return $this->belongsTo(Course::class,'course_id','id');
    }
    public function exam_results(){
        return $this->hasMany(Exam_Result::class,'exam_id','id');
    }
}
