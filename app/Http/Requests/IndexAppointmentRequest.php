<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class IndexAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'vet_id' => 'nullable|integer|exists:users,id',
            'dateRange' => 'nullable|string',
            'animalTypes' => 'nullable|string',
            'page' => 'nullable|string',
        ];
    }
}
