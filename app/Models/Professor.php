<?php

namespace App\Models;

use App\Enums\AcademicTitles;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    /** @use HasFactory<\Database\Factories\ProfessorsFactory> */
    use HasFactory,HasUlids;
    
    protected $table ="professors";
    protected $fillable=['title','user_id'];
    protected $keyType = 'string';
    protected $casts = [
        'title' => AcademicTitles::class,
    ];
    public function user()  {
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function courses()  {
        return $this->hasMany(Course::class,'professor_id','id');
    }
    
}
