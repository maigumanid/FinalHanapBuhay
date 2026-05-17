<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['nullable', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role'     => ['required', 'in:client,worker'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'       => 'An account with this email already exists.',
            'password.confirmed' => 'Passwords do not match.',
            'role.required'      => 'Please select a role (client or worker).',
            'role.in'            => 'Invalid role selected.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator): never
    {
        session()->flash('auth_modal', 'signup');
        throw (new \Illuminate\Validation\ValidationException($validator))
            ->redirectTo(back()->getTargetUrl())
            ->errorBag('register');
    }
}
