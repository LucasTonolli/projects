<?php

namespace App\Http\Requests;

use App\Enums\ProjectStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CloseProjectRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'outcome' => ['required', Rule::in([ProjectStatus::Completed->value, ProjectStatus::Abandoned->value])],
            'learning' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'outcome.required' => 'Escolha o desfecho do projeto.',
            'outcome.in' => 'Desfecho inválido.',
            'learning.required' => 'Conte o que você aprendeu.',
            'learning.max' => 'O aprendizado deve ter no máximo 5000 caracteres.',
        ];
    }

    public function outcome(): ProjectStatus
    {
        return ProjectStatus::from($this->string('outcome')->toString());
    }
}
