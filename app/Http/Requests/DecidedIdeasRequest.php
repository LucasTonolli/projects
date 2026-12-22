<?php

namespace App\Http\Requests;

use App\Enums\IdeaStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DecidedIdeasRequest extends FormRequest
{
    /**
     * Filter of "Descartadas e promovidas". Unknown values fall back to "Todas".
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['nullable', 'string'],
        ];
    }

    /**
     * Discarded or promoted; null means "Todas".
     */
    public function status(): ?IdeaStatus
    {
        $status = IdeaStatus::tryFrom($this->string('status')->toString());

        return in_array($status, [IdeaStatus::Discarded, IdeaStatus::Promoted], true) ? $status : null;
    }
}
