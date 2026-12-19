<?php

namespace App\Actions\Notes;

use App\Enums\NoteType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

trait ValidatesNote
{
    /**
     * @param  array<string, mixed>  $input
     * @return array{title: string, content: string, type: string, tag_ids?: list<int>}
     */
    protected function validateNote(array $input): array
    {
        /** @var array{title: string, content: string, type: string, tag_ids?: list<int>} */
        return Validator::make($input, [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'type' => ['required', Rule::enum(NoteType::class)],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ], [
            'title.required' => 'O título da nota é obrigatório.',
            'title.max' => 'O título da nota deve ter no máximo 255 caracteres.',
            'content.required' => 'O conteúdo da nota é obrigatório.',
            'type.required' => 'Escolha o tipo da nota.',
            'type.enum' => 'Tipo de nota inválido.',
            'tag_ids.*.exists' => 'Tag inválida.',
        ])->validate();
    }
}
