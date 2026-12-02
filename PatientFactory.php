<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
    return [
        'nik' => $this->faker->unique()->numerify('################'),
        'name' => $this->faker->name(),
        'address' => $this->faker->address(),
        'date_of_birth' => $this->faker->date('Y-m-d', '-20 years'),
        'gender' => $this->faker->randomElement(['L', 'P']),
        'phone_number' => $this->faker->numerify('08##########'),
    ];
    }
}
