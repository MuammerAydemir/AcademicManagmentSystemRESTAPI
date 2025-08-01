<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course_Registrations extends Model
{
    /** @use HasFactory<\Database\Factories\CourseRegistrationsFactory> */
    use HasFactory;
    
    protected $table ="course_registrations";
    protected $fillable=[];
}
