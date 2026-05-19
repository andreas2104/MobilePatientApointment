<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        return PatientResource::collection(Patient::all());
    }

    /**
     * @return \App\Http\Resources\PatientResource
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "name"  => "required|string|max:255",
            "email" => "required|email|unique:patients,email",
            "phone" => "nullable|string",
        ]);

        $patient = Patient::create($validated);
        return new PatientResource($patient);
    }

    public function show(Patient $patient)
    {
        // On charge les rendez-vous du patient pour les voir dans le détail
        return new PatientResource($patient->load('appointments'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            "name"  => "sometimes|string|max:255",
            "email" => "sometimes|email|unique:patients,email," . $patient->id,
            "phone" => "nullable|string",
        ]);

        $patient->update($validated);
        return new PatientResource($patient);
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return response()->noContent();
    }
}