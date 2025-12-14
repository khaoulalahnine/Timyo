<?php


namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;


class StoreAppointmentRequest extends FormRequest
{
public function authorize(): bool { return auth()->check(); }
public function rules(): array
{
return [
'name' => 'required|string|max:255',
'date' => 'required|date|after_or_equal:today',
'time' => 'required|date_format:H:i',
'statut' => 'sometimes|string',
];
}
}