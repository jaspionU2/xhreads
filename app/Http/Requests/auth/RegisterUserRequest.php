<?php

namespace App\Http\Requests\auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'min:3', 'max:100', 'string'],
            'email' => ['required', 'email'],
            'new_password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->max(150)
            ],
            'password_confirmation' => [
                'required',
                Password::min(8)
                    ->max(150)
            ]
        ];
    }
}
