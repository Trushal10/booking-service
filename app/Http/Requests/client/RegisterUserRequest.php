<?php

namespace App\Http\Requests\client;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:25'],
            'email' => ['required', 'email', 'max:50', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'numeric', 'max_digits:20', 'unique:users'],
            'address' => ['nullable', 'string', 'max:255'],
            'type' => ['required'],
            'city' => ['nullable', 'string', 'max:50'],
            'image' => ['nullable'],
        ];
    }
}
