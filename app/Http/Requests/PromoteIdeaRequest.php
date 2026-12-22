<?php

namespace App\Http\Requests;

use App\Enums\PromotionMode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromoteIdeaRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'goal' => ['required', 'string', 'max:5000'],
            'done_criteria' => ['required', 'string', 'max:5000'],
            'first_task' => ['required', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'mode' => ['required', Rule::enum(PromotionMode::class)],
            'return_to' => ['nullable', Rule::in(['review'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'goal.required' => 'O objetivo é obrigatório.',
            'goal.max' => 'O objetivo deve ter no máximo 5000 caracteres.',
            'done_criteria.required' => 'O critério de pronto é obrigatório.',
            'done_criteria.max' => 'O critério de pronto deve ter no máximo 5000 caracteres.',
            'first_task.required' => 'A primeira tarefa é obrigatória.',
            'first_task.max' => 'A primeira tarefa deve ter no máximo 255 caracteres.',
            'client_name.max' => 'O cliente deve ter no máximo 255 caracteres.',
            'mode.required' => 'Escolha como criar o projeto.',
            'mode.enum' => 'Escolha como criar o projeto.',
        ];
    }

    /**
     * @return array{goal: string, done_criteria: string, first_task: string, client_name?: string|null}
     */
    public function projectInput(): array
    {
        /** @var array{goal: string, done_criteria: string, first_task: string, client_name?: string|null} */
        return $this->safe()->except(['mode', 'return_to']);
    }

    /**
     * Promoting from the weekly review goes back to the triage instead of the Ideas page.
     */
    public function returnsToReview(): bool
    {
        return $this->validated('return_to') === 'review';
    }

    public function mode(): PromotionMode
    {
        return $this->enum('mode', PromotionMode::class) ?? PromotionMode::Activate;
    }
}
