<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentsFactory> */
    use HasFactory,HasUlids;

    protected $table = "students";
    protected $fillable = ['student_number','user_id'];
    protected $keyType = 'string';
public $incrementing = false;
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_registrations', 'student_id', 'course_id');
    }
    public function exam_results(){
        return $this->hasMany(Exam_Result::class,'student_id','id');
    }
}
