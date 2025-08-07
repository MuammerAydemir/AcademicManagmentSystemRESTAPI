<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UsersFactory> */
    use HasFactory,HasUlids,HasApiTokens;
    protected $table ="users";
    protected $fillable=['username','email','password','birthday_date','role_id'];
    protected $keyType = 'string';
    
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
