<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'La date est obligatoire.',
            'date.after_or_equal' => 'La date ne peut pas être dans le passé.',
            'time.required' => 'L\'heure est obligatoire.',
            'time.date_format' => 'Le format de l\'heure doit être HH:MM.',
        ];
    }
}