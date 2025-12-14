<?php


namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class UpdateAppointmentRequest extends FormRequest
{
public function authorize(): bool { return auth()->check(); }
public function rules(): array
{
return [
'name' => 'sometimes|string|max:255',
'date' => 'sometimes|date|after_or_equal:today',
'time' => 'sometimes|date_format:H:i',
'statut' => 'sometimes|string',
];
}
}