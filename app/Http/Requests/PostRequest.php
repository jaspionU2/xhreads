<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\StopOnFirstFailure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

#[StopOnFirstFailure]
class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    // #[Override]
    // protected function prepareForValidation()
    // {
    //     $this->merge([
    //         'slug' => Str::slug($this->title),
    //         'likes' => 0,
    //         'user_id' => 1
    //     ]);
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'body' => ['required', 'string', 'min:10'],
            'status' => ['sometimes', 'in:rascunho,publicado'],
            //             'image' => ['nullable', 'image', 'size:2048', 'mimes:jpeg,jpg,png']
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'O título é obrigatório.',
            'title.string' => 'O título deve ser um texto.',
            'title.min' => 'O título deve ter pelo menos 5 caracteres.',
            'title.max' => 'O título não pode ter mais de 255 caracteres.',
            'body.required' => 'O corpo é obrigatório.',
            'body.string' => 'O corpo deve ser um texto.',
            'body.min' => 'O corpo deve ter pelo menos 10 caracteres.',
            'status.sometimes' => 'O status é obrigatorio',
            'status.in' => 'Status inválido.',
            'image.nullable' => 'O campo foi informado e não é uma imagem.',
            'image.image' => 'O arquivo deve ser uma imagem',
            'image.size' => 'O arquivo é muito grande no máximo 2 MB.',
            'image.mimes' => 'A extensão da imagem não é valida, deve ser: jpeg, jpg, png.',
        ];
    }
}
