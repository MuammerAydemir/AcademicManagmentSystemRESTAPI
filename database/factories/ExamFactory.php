<?php

namespace Database\Factories;

use App\Enums\ExamTypes;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Exams>
 */
class ExamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $randomExamType=array_column(ExamTypes::cases(),'value');
        return [
            'course_id' => \App\Models\Course::factory(), 
            'type'=>$this->faker->randomElement($randomExamType),
            'date_time'=>$this->faker->dateTimeBetween('+1 week', '+1 month'),
        ];
    }
}
