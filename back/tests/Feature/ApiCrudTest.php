<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Appointment;
use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_patients(): void
    {
        Patient::factory()->count(3)->create();

        $response = $this->getJson('/api/patients');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_patient(): void
    {
        $response = $this->postJson('/api/patients', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'John Doe')
            ->assertJsonPath('data.email', 'john@example.com');

        $this->assertDatabaseHas('patients', ['email' => 'john@example.com']);
    }

    public function test_cannot_create_patient_with_duplicate_email(): void
    {
        Patient::factory()->create(['email' => 'john@example.com']);

        $response = $this->postJson('/api/patients', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $response->assertStatus(422);
    }

    public function test_can_show_patient(): void
    {
        $patient = Patient::factory()->create();

        $response = $this->getJson('/api/patients/' . $patient->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $patient->id);
    }

    public function test_can_update_patient(): void
    {
        $patient = Patient::factory()->create();

        $response = $this->putJson('/api/patients/' . $patient->id, [
            'name' => 'Updated Name',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Name');
    }

    public function test_can_delete_patient(): void
    {
        $patient = Patient::factory()->create();

        $response = $this->deleteJson('/api/patients/' . $patient->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
    }

    public function test_can_list_appointments(): void
    {
        $patient = Patient::factory()->create();
        Appointment::factory()->count(3)->for($patient)->create();

        $response = $this->getJson('/api/appointments');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_appointment(): void
    {
        $patient = Patient::factory()->create();
        $date = now()->addDay()->format('Y-m-d H:i:s');

        $response = $this->postJson('/api/appointments', [
            'patient_id' => $patient->id,
            'appointment_date' => $date,
            'reason' => 'Checkup',
            'status' => 'scheduled',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.reason', 'Checkup');

        $this->assertDatabaseHas('appointments', ['reason' => 'Checkup']);
    }

    public function test_cannot_create_appointment_in_past(): void
    {
        $patient = Patient::factory()->create();

        $response = $this->postJson('/api/appointments', [
            'patient_id' => $patient->id,
            'appointment_date' => now()->subDay()->format('Y-m-d H:i:s'),
            'status' => 'scheduled',
        ]);

        $response->assertStatus(422);
    }

    public function test_can_show_appointment(): void
    {
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->for($patient)->create();

        $response = $this->getJson('/api/appointments/' . $appointment->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $appointment->id);
    }

    public function test_can_update_appointment(): void
    {
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->for($patient)->create();

        $response = $this->putJson('/api/appointments/' . $appointment->id, [
            'reason' => 'Updated reason',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.reason', 'Updated reason');
    }

    public function test_can_delete_appointment(): void
    {
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->for($patient)->create();

        $response = $this->deleteJson('/api/appointments/' . $appointment->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }
}