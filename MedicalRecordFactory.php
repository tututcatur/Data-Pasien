<?php

namespace Database\Factories;

use App\Models\MedicalRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicalRecord>
 */
class MedicalRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
    return [
        'appointment_id' => \App\Models\Appointment::factory(),
        'diagnosis' => $this->faker->sentence(6),
        'prescription' => $this->faker->words(3, true),
    ];
    }
}
