<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->regexify('STU[0-9]{3}'),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'major' => $this->faker->randomElement([
                'Informatics',
                'Information Systems',
                'Management',
                'Communication',
            ]),
            'semester' => $this->faker->numberBetween(1, 8),
        ];
    }
}
