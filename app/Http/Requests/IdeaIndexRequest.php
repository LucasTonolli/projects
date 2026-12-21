<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IdeaIndexRequest extends FormRequest
{
    /**
     * Filters of the "Guardadas" list.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tag' => ['nullable', 'integer', 'exists:tags,id'],
            'excitement' => ['nullable', 'integer', 'between:1,3'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tag.integer' => 'Tag inválida.',
            'tag.exists' => 'Tag inválida.',
            'excitement.integer' => 'A empolgação deve ser de 1 a 3.',
            'excitement.between' => 'A empolgação deve ser de 1 a 3.',
        ];
    }

    /**
     * @return array{tag: int|null, excitement: int|null}
     */
    public function filters(): array
    {
        return [
            'tag' => $this->filled('tag') ? $this->integer('tag') : null,
            'excitement' => $this->filled('excitement') ? $this->integer('excitement') : null,
        ];
    }
}
