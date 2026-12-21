<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PauseProjectRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pause_reason' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pause_reason.required' => 'Informe o motivo da pausa.',
            'pause_reason.max' => 'O motivo da pausa deve ter no máximo 255 caracteres.',
            'pause_reason.not_regex' => 'O motivo da pausa deve ter uma linha só.',
        ];
    }
}
