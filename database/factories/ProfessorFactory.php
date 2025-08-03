<?php

namespace Database\Factories;

use App\Models\User;
use App\Enums\AcademicTitles;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Professors>
 */
class ProfessorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $randomAcTitle=array_column(AcademicTitles::cases(), 'value');
        return [
            'user_id' => \App\Models\User::factory(),
            'title'=>$this->faker->randomElement($randomAcTitle),
        ];
    }
}
