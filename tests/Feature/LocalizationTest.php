<?php

use Illuminate\Support\Facades\Validator;

it('uses Brazilian Portuguese by default', function () {
    expect(app()->getLocale())->toBe('pt_BR');
});

it('translates the framework validation messages', function () {
    $validator = Validator::make(['email' => 'invalido'], ['email' => ['required', 'email'], 'name' => ['required']]);

    expect($validator->errors()->all())->toBe([
        'O campo email deve ser um endereço de e-mail válido.',
        'O campo nome é obrigatório.',
    ]);
});
