<?php

namespace App\Http\Requests;

use App\Enums\ProjectStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProjectIndexRequest extends FormRequest
{
    /**
     * Filters of the project list. Unknown statuses fall back to "Todos".
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['nullable', 'string'],
            'search' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'search.max' => 'A busca deve ter no máximo 255 caracteres.',
        ];
    }

    /**
     * @return array{status: ProjectStatus|null, search: string|null}
     */
    public function filters(): array
    {
        $search = trim($this->string('search')->toString());

        return [
            'status' => ProjectStatus::tryFrom($this->string('status')->toString()),
            'search' => $search === '' ? null : $search,
        ];
    }
}
