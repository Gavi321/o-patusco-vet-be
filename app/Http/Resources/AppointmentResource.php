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
            'person_name' => $this->person_name,
            'email' => $this->email,
            'animal_name' => $this->animal_name,
            'animal_type' => $this->animal_type,
            'animal_age' => $this->animal_age,
            'symptoms' => $this->symptoms,
            'date' => $this->date,
            'period' => $this->period,
            'vet_id' => $this->vet_id,
            'vet' => $this->vet?->name,
        ];
    }
}
