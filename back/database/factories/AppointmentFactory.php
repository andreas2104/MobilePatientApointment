<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Patient;
use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'appointment_date' => fake()->dateTimeBetween('+1 day', '+1 month'),
            'reason' => fake()->sentence(),
            'status' => AppointmentStatus::SCHEDULED,
        ];
    }
}