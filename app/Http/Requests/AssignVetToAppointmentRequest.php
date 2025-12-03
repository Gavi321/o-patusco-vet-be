<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class AssignVetToAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && isset($user->role) && $user->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'vet_id' => 'required|integer|exists:users,id',
        ];
    }
}
