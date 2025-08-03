<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Role;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Users>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = User::class;
    public function definition(): array
    {
        $randompasword=$this->faker->password(8);
        return [
            'role_id' => \App\Models\Role::factory(),
            'username'=>$this->faker->unique()->userName(),
            'email'=>$this->faker->unique()->safeEmail(),
            'password'=>bcrypt($randompasword),
            'birthday_date'=>$this->faker->dateTimeBetween('-65 years','-25 year')->format('Y-m-d'),
        ];
    }
}
