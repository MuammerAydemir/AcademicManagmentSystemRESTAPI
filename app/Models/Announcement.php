<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    /** @use HasFactory<\Database\Factories\AnnouncementsFactory> */
    use HasFactory,HasUlids;
    
    protected $table ="announcements";
    protected $fillable=['title','content','course_id'];
    protected $keyType = 'string';
    public function course()
    {
        return $this->belongsTo(Course::class,'course_id','id');
    }
}
