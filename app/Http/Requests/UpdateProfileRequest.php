<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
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
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->user())],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'bio' => ['nullable', 'max:160', 'string'],
            'current_password' => ['required_with:password', 'current_password'],
            'password' => [
                'nullable',
                'confirmed',
                Password::min(8)
                    ->max(150),
            ],
            'password_confirmation' => ['required_with:password'],
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'profile_picture.image' => 'Tipo de arquivo inválido. Escolha uma imagem JPEG, PNG ou WebP.',
            'profile_picture.mimes' => 'Tipo de arquivo inválido. Escolha uma imagem JPEG, PNG ou WebP.',
            'profile_picture.max' => 'A imagem selecionada excede o limite de 2 MB.',
        ];
    }
}
