<?php

namespace App\Http\Requests\client;

use App\Models\UserAddress;
use Illuminate\Foundation\Http\FormRequest;

class UserAddressRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'numeric', 'max_digits:50'],
            'city' => ['required', 'string', 'max:50'],
            'pincode' => ['required', 'numeric', 'max_digits:50'],
            'state' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:'.implode(',', UserAddress::TYPES)],
        ];

        return $rules;
    }
}
