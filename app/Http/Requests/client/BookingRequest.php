<?php

namespace App\Http\Requests\client;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'address_id' => ['required', 'numeric', 'min:1'],
            'date' => ['required'],
            'slot' => ['required'],
            'payment_method' => ['required', 'string'],
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Select any one payment Option.',
            'address_id.required' => 'Select any one address.',
            'address_id.numeric' => 'Address must be a valid numeric value.',
        ];
    }
}
