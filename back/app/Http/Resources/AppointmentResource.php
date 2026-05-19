<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'appointment_date' => $this->appointment_date,
            'reason' => $this->reason,
            'status' => $this->status,
            'patient' => new PatientResource($this->whenLoaded('patient')),
        ];
    }
}
