<?php

namespace App\Http\Requests;

use App\Helper\CommonHelper;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class TechnicianRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:25'],
            'email' => ['required', 'email', 'max:50', 'unique:users'],
            'phone' => ['nullable', 'numeric', 'max_digits:20', 'unique:users'],
            'address' => ['nullable', 'string', 'max:255'],
            'role' => ['required'],
            'city' => ['nullable', 'string', 'max:50'],
            'service_id' => ['required', 'array'],
            'image' => ['nullable', File::types(['jpeg', 'jpg', 'png', 'webp'])->max(2 * 1000)],
            'is_active' => ['required', 'boolean'],
        ];

        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $technician = $this->route('technician');
            $rules['email'] = [
                'required', 'string', 'max:255',
                Rule::unique('users', 'email')->ignore($technician->id),
            ];
            $rules['phone'] = [
                'required', 'string', 'max:255',
                Rule::unique('users', 'phone')->ignore($technician->id),
            ];
            $rules['image'] = array_merge(['nullable'], CommonHelper::getFileValidationRule('image', ['jpeg', 'jpg', 'png', 'webp'], (2 * 1000)));
        }

        return $rules;
    }

    public function validated($key = null, $default = null)
    {
        $inputs = parent::validated();
        $inputs['is_active'] = $inputs['is_active'] ?? 0;

        return $inputs;
    }
}
