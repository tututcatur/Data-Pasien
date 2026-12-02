<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
    return [
        'name' => 'Dr. ' . $this->faker->name(),
        'specialization' => $this->faker->randomElement(['Umum', 'Anak', 'Gigi', 
        'Penyakit Dalam']),
        'phone_number' => $this->faker->numerify('08##########'),
    ];
    }
}
