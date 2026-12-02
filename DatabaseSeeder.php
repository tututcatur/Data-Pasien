<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 5 data Dokter
        $doctors = Doctor::factory(5)->create();

        // 2. Buat 10 data Pasien beserta Appointment & Medical Record-nya
        $patients = Patient::factory(10)->create();

        foreach ($patients as $patient) {
            $appointment = Appointment::factory()->create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctors->random()->id,
                'status' => 'Completed',
            ]);

            MedicalRecord::factory()->create([
                'appointment_id' => $appointment->id,
            ]);
        }
    }
}