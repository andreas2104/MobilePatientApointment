<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Enums\AppointmentStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class AppointmentController extends Controller
{
    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        // On utilise eager loading (with) pour éviter le problème de requêtes N+1
        return AppointmentResource::collection(Appointment::with('patient')->latest()->get());
    }

    /**
     * @return \App\Http\Resources\AppointmentResource
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "patient_id"       => "required|exists:patients,id",
            "appointment_date" => "required|date|after:now",
            "reason"           => "nullable|string",
            "status"           => ["required", new Enum(AppointmentStatus::class)],
        ]);

        // Check if an appointment already exists for the same date/time
        $exists = Appointment::where('appointment_date', $validated['appointment_date'])->exists();
        if ($exists) {
            return response()->json([
                'message' => 'The selected appointment date is already taken.',
                'errors' => ['appointment_date' => ['Already taken.']]
            ], 422);
        }

        $appointment = Appointment::create($validated);
        return new AppointmentResource($appointment->load('patient'));
    }

    public function show(Appointment $appointment)
    {
        return new AppointmentResource($appointment->load('patient'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            "appointment_date" => "sometimes|date|after:now",
            "reason"           => "sometimes|nullable|string",
            "status"           => ["sometimes", new Enum(AppointmentStatus::class)],
        ]);

        $appointment->update($validated);
        return new AppointmentResource($appointment);
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->noContent();
    }
}

