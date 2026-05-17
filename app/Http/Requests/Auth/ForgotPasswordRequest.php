<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email address is required.',
            'email.email'    => 'Enter a valid email address.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator): never
    {
        session()->flash('auth_modal', 'forgot_pass');
        throw (new \Illuminate\Validation\ValidationException($validator))
            ->redirectTo(back()->getTargetUrl())
            ->errorBag('forgot');
    }
}
