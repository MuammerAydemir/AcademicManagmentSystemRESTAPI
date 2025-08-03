<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    /** @use HasFactory<\Database\Factories\UsersFactory> */
    use HasFactory;
    protected $table ="users";
    protected $fillable=['username','email','password','birthday_date','role_id'];

    
    public function role(){
        return $this->belongsTo(Role::class,'role_id','id');
    }

    public function student(){
        return $this->hasOne(Student::class,'user_id','id');
    }
      public function professor(){
        return $this->hasOne(Professor::class,'user_id','id');
    }
    
}
