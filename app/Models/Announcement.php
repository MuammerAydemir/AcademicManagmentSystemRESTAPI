<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    /** @use HasFactory<\Database\Factories\AnnouncementsFactory> */
    use HasFactory;
    
    protected $table ="announcements";
    protected $fillable=['title','content','course_id'];
    public function course()
    {
        return $this->belongsTo(Course::class,'course_id','id');
    }
}
