<?php

namespace App\Http\Requests;

use App\Enums\ProjectStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ArchiveIndexRequest extends FormRequest
{
    /**
     * Filter of the "Arquivo" tabs. Unknown values fall back to "Todos".
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'outcome' => ['nullable', 'string'],
        ];
    }

    /**
     * Completed or abandoned; null means "Todos".
     */
    public function outcome(): ?ProjectStatus
    {
        $outcome = ProjectStatus::tryFrom($this->string('outcome')->toString());

        return $outcome?->isArchived() ? $outcome : null;
    }
}
