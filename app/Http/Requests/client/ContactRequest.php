<?php

namespace App\Http\Requests\client;

use App\Validators\V3Captcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ContactRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email'],
            'phone' => ['required', 'numeric', 'max_digits:20'],
            'city' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isEmpty()) {
                $recaptcha = $this->input('recaptcha');
                $rule = new V3Captcha;

                if (! $rule->validate('recaptcha', $recaptcha, [], $validator)) {
                    $validator->errors()->add('recaptcha', 'Captcha verification failed.');
                }
            }
        });
    }

    public function messages()
    {
        return [
            'recaptcha.required' => 'Captcha is required.',
            'recaptcha' => 'Invalid Captcha. Refresh and try again.',
        ];
    }
}
