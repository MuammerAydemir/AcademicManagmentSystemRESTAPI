<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    /** @use HasFactory<\Database\Factories\UsersFactory> */
    use HasFactory;
    protected $table ="users";
    protected $fillable=[];
    public function roles(){
        return $this->belongsTo(Users::class);
    }
    
}
