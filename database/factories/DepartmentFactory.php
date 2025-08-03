<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Departments>
 */
class DepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $example_departments=[
            'Faculty of Dentistry',
            'Faculty of Pharmacy',
            'Faculty of Science',
            'Faculty of Law',
            'Faculty of Arts',
            'Faculty of Communication',
            'Faculty of Technology'
        ];
        return [
            'name'=>$this->faker->unique()->randomElement($example_departments),
        ];
    }
}
