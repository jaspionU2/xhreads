<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Comments;
use Illuminate\Support\Facades\Auth;

class CommentsRequest extends FormRequest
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
            'comment' => ['required', 'string', 'min:5', 'max:300'],
            'parent_id' => [
                'nullable',
                'integer',
                // Recursivo: qualquer comentário do mesmo post (top-level ou
                // resposta) pode ser pai — filhos dos filhos sem limite.
                Rule::exists('comments', 'id')
                    ->where(
                        fn($query) =>
                        $query->where('post_id', $this->route('post')?->id)
                    ),
            ],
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
            'comment.required' => 'O comentário é obrigatório.',
            'comment.string' => 'O comentário deve ser um texto.',
            'comment.min' => 'O comentário deve ter pelo menos 5 caracteres.',
            'comment.max' => 'O comentário não pode ter mais de 300 caracteres.',
            'parent_id.integer' => 'Resposta inválida.',
            'parent_id.exists' => 'A resposta deve pertencer ao mesmo post.',
        ];
    }

    /**
     * Teto de profundidade: no máximo 6 níveis (top + 5 respostas).
     * Protege Blade/eager-load de chains patológicas.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->has('parent_id')) {
                return;
            }
            $parentId = $this->input('parent_id');
            if (!$parentId) {
                return;
            }
            $chain = 0;
            $current = Comments::query()->find($parentId);
            while ($current && $chain <= 5) {
                $chain++;
                $current = $current->parent_id
                    ? Comments::query()->find($current->parent_id)
                    : null;
            }
            if ($chain > 5) {
                $validator->errors()->add('parent_id', 'Limite de respostas aninhadas atingido.');
            }
        });
    }

    /**
     * Marca qual form deve reabrir no feed quando a validação falha.
     */
    protected function failedValidation(Validator $validator)
    {
        session()->flash('comment_open_post', $this->route('post')?->id);
        session()->flash('comment_open_parent', $this->input('parent_id') ?? 'top');

        parent::failedValidation($validator);
    }
}
