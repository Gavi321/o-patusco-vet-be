<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Appointment;
use App\Http\Requests\AssignVetToAppointmentRequest;

class AppointmentVetController extends Controller
{
    public function assignAppointmentToVet(Appointment $appointment, AssignVetToAppointmentRequest $request): JsonResponse
    {
        \Log::info('AppointmentVetController::assignAppointmentToVet called', ['appointment_id' => $appointment->id]);

        // Authorize using the appointment instance (policy expects a User and uses role check)
        $this->authorize('assignVet', $appointment);

        $validatedData = $request->validated();
        $vetId = $validatedData['vet_id'] ?? null;

        if (! $vetId) {
            return response()->json(['message' => 'vet_id is required'], 422);
        }

        try {
            $appointment->update(['vet_id' => $vetId]);
            return response()->json(['message' => 'Appointment assigned to vet successfully']);
        } catch (\Exception $e) {
            \Log::error('Failed to assign appointment to vet', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to assign appointment to vet'], 500);
        }
    }
}
