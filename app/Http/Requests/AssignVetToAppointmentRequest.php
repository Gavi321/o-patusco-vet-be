<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class AssignVetToAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ensure a user is authenticated and has the admin role.
        $user = $this->user();
        \Log::info($this->user());
        return $user && isset($user->role) && $user->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'vet_id' => 'required|integer|exists:users,id',
        ];
    }
}
