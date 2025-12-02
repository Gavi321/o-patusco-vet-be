<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'person_name' => 'required|string|max:255',
            'email' => 'required|email',
            'animal_name' => 'required|string|max:255',
            'animal_type' => 'required|string|max:255',
            'animal_age' => 'required|integer|min:0',
            'symptoms' => 'required|string|max:1000',
            'date' => 'required|date_format:Y-m-d',
            'period' => 'required|in:morning,afternoon'
        ];
    }
}
