<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\UserTypes;
class Role extends Model
{
    /** @use HasFactory<\Database\Factories\RolesFactory> */
    use HasFactory;

    protected $table ="roles";
    protected $fillable=["role"];
    protected $casts = [
        'role' => UserTypes::class,
    ];
    public function users(){
        return $this->hasMany(User::class,'role_id','id');
    }
}
