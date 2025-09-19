<?php

namespace App\Http\Requests;

use App\Helper\CommonHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class CategoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'summary' => ['nullable', 'string', 'max:225'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
            'image' => ['nullable', File::types(['jpeg', 'jpg', 'png', 'webp'])->max(2 * 1000)],
            'icon_img' => ['nullable', File::types(['jpeg', 'jpg', 'png', 'webp', 'svg'])->max(1 * 500)],
        ];

        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $rules['name'] = ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($this->category->id)];
            $rules['image'] = array_merge(['nullable'], CommonHelper::getFileValidationRule('image', ['jpeg', 'jpg', 'png', 'webp'], (2 * 1000)));
            $rules['icon_img'] = array_merge(['nullable'], CommonHelper::getFileValidationRule('icon_img', ['jpeg', 'jpg', 'png', 'webp', 'svg'], (1 * 500)));
        }

        return $rules;
    }

    public function validated($key = null, $default = null)
    {
        $inputs = parent::validated();
        $inputs['status'] = $inputs['status'] ?? 0;
        $inputs['slug'] = Str::slug($inputs['name'], '-') ?: CommonHelper::makeSlug($inputs['name']);

        return $inputs;
    }
}
