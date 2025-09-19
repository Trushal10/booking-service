<?php

namespace App\Http\Requests;

use App\Helper\CommonHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class SettingRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:50'],
            'contact_no' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'city' => ['nullable', 'string', 'max:50'],
            'facebook' => ['nullable', 'url'],
            'instagram' => ['nullable', 'url'],
            'image' => ['nullable', File::types(['jpeg', 'jpg', 'png', 'webp'])->max(1 * 1024)],
        ];

        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $rules['image'] = array_merge(['nullable'], CommonHelper::getFileValidationRule('image', ['jpeg', 'jpg', 'png', 'webp'], (1 * 500)));
        }

        return $rules;
    }
}
