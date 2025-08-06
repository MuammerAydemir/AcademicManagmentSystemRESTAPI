<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentsFactory> */
    use HasFactory,HasUlids;
    protected $table ="departments";
    protected $fillable=['name'];
    protected $keyType = 'string';
    public function courses()  {
        return $this->hasMany(Course::class);
    }
}
