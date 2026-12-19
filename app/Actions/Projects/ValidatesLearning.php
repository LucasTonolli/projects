<?php

namespace App\Actions\Projects;

use Illuminate\Support\Facades\Validator;

trait ValidatesLearning
{
    protected function validateLearning(?string $learning): void
    {
        Validator::make(
            ['learning' => $learning],
            ['learning' => ['required', 'string', 'max:5000']],
            [
                'learning.required' => 'Conte o que você aprendeu.',
                'learning.max' => 'O aprendizado deve ter no máximo 5000 caracteres.',
            ],
            ['learning' => 'aprendizado'],
        )->validate();
    }
}
