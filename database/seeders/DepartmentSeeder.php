<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $departments = [
            'Faculty of Dentistry',
            'Faculty of Pharmacy',
            'Faculty of Science',
            'Faculty of Law',
            'Faculty of Arts',
            'Faculty of Communication',
            'Faculty of Technology',
        ];

        foreach ($departments as $name) {
            Department::factory()->create(['name' => $name]);
        }
    }
}
