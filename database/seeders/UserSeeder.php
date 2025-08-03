<?php

namespace Database\Seeders;

use App\Enums\UserTypes;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', UserTypes::ADMIN->value)->first();
        $professorRole = Role::where('name', UserTypes::PROFESSOR->value)->first();
        $studentRole = Role::where('name', UserTypes::STUDENT->value)->first();

        User::factory(2)->for($adminRole)->create();

        User::factory(5)
            ->for($professorRole)
            ->hasProfessor() 
            ->create();
        
        User::factory(10)
            ->for($studentRole)
            ->hasStudent() 
            ->create();
    }
}
