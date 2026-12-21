<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ResumeProjectRequest extends FormRequest
{
    /**
     * pause_reason is optional: the reason given to the active project that
     * swaps places with the resumed one (defaults to "Pausado para ativar «X».").
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pause_reason' => ['nullable', 'string', 'max:255', 'not_regex:/[\r\n]/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pause_reason.max' => 'O motivo da pausa deve ter no máximo 255 caracteres.',
            'pause_reason.not_regex' => 'O motivo da pausa deve ter uma linha só.',
        ];
    }
}
