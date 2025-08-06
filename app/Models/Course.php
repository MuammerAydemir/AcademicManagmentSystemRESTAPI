<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CoursesFactory> */
    use HasFactory,HasUlids;

    protected $table = "courses";
    protected $fillable = ['name','code','department_id','professor_id'];
    protected $keyType = 'string';
    public $incrementing = false;
    public function department()
    {
        return $this->belongsTo(Department::class,'department_id','id');
    }
    public function professor()
    {
        return $this->belongsTo(Professor::class,'professor_id','id');
    }
    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_registrations', 'course_id', 'student_id');
    }
    public function exams()
    {
        return $this->hasMany(Exam::class,'course_id','id');
    }
    public function announcements()
    {
        return $this->hasMany(Announcement::class,'course_id','id');
    }
}
