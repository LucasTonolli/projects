<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

it('creates a verified user from the options', function () {
    $this->artisan('hub:create-user', [
        '--name' => 'Lucas',
        '--email' => 'lucas@example.com',
        '--password' => 'uma-senha-segura',
    ])
        ->expectsOutput('Usuário lucas@example.com criado.')
        ->assertSuccessful();

    $user = User::query()->sole();
    expect($user)
        ->name->toBe('Lucas')
        ->email->toBe('lucas@example.com')
        ->email_verified_at->not->toBeNull();
    expect(Hash::check('uma-senha-segura', $user->password))->toBeTrue();
});

it('asks for the missing fields and the password twice', function () {
    $this->artisan('hub:create-user')
        ->expectsQuestion('Nome', 'Lucas')
        ->expectsQuestion('E-mail', 'lucas@example.com')
        ->expectsQuestion('Senha', 'uma-senha-segura')
        ->expectsQuestion('Confirme a senha', 'uma-senha-segura')
        ->assertSuccessful();

    expect(Hash::check('uma-senha-segura', User::query()->sole()->password))->toBeTrue();
});

it('rejects a password confirmation that does not match', function () {
    $this->artisan('hub:create-user', ['--name' => 'Lucas', '--email' => 'lucas@example.com'])
        ->expectsQuestion('Senha', 'uma-senha-segura')
        ->expectsQuestion('Confirme a senha', 'outra-senha')
        ->assertFailed();

    expect(User::query()->count())->toBe(0);
});

it('generates and shows a password when running without interaction', function () {
    $exitCode = Artisan::call('hub:create-user', [
        '--name' => 'Lucas',
        '--email' => 'lucas@example.com',
        '--no-interaction' => true,
    ]);

    expect($exitCode)->toBe(0);
    preg_match('/Senha gerada: (\S+)/', Artisan::output(), $matches);
    expect($matches)->toHaveCount(2);
    expect(Hash::check($matches[1], User::query()->sole()->password))->toBeTrue();
});

it('fails without creating a user when the data is invalid', function (array $options) {
    User::factory()->create(['email' => 'lucas@example.com']);

    $this->artisan('hub:create-user', [...$options, '--password' => 'uma-senha-segura', '--no-interaction' => true])
        ->assertFailed();

    expect(User::query()->count())->toBe(1);
})->with([
    'missing name' => [['--email' => 'novo@example.com']],
    'invalid email' => [['--name' => 'Lucas', '--email' => 'não-é-email']],
    'email already taken' => [['--name' => 'Lucas', '--email' => 'lucas@example.com']],
]);
