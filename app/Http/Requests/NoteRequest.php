<?php

namespace App\Http\Requests;

use App\Enums\NoteType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Creating and editing a note ("Editar Markdown").
 */
class NoteRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'type' => ['required', Rule::enum(NoteType::class)],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'O título da nota é obrigatório.',
            'title.max' => 'O título da nota deve ter no máximo 255 caracteres.',
            'content.required' => 'O conteúdo da nota é obrigatório.',
            'type.required' => 'Escolha o tipo da nota.',
            'type.enum' => 'Tipo de nota inválido.',
            'tag_ids.*.exists' => 'Tag inválida.',
        ];
    }

    /**
     * @return array{title: string, content: string, type: string, tag_ids?: list<int>}
     */
    public function noteInput(): array
    {
        /** @var array{title: string, content: string, type: string, tag_ids?: list<int>} */
        return $this->validated();
    }
}
