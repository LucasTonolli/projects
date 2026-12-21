<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ReorderTasksRequest extends FormRequest
{
    /**
     * The open tasks' ids in the new order. Matching them against the project's
     * open tasks is done by the ReorderTasks Action.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'task_ids' => ['required', 'array'],
            'task_ids.*' => ['integer', 'distinct'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'task_ids.required' => 'Informe a nova ordem das tarefas.',
            'task_ids.*.integer' => 'Tarefa inválida.',
            'task_ids.*.distinct' => 'Cada tarefa deve aparecer uma vez só.',
        ];
    }

    /**
     * @return list<int>
     */
    public function taskIds(): array
    {
        return array_values(array_map('intval', (array) $this->validated('task_ids')));
    }
}
