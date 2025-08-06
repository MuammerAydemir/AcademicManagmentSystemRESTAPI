<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\UserTypes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Role extends Model
{
    /** @use HasFactory<\Database\Factories\RolesFactory> */
    use HasFactory,HasUlids;

    protected $table ="roles";
    protected $fillable=["role"];
    protected $keyType = 'string';
    protected $casts = [
        'role' => UserTypes::class,
    ];
    public function users(){
        return $this->hasMany(User::class,'role_id','id');
    }
}
