<?php

namespace App\Console\Commands;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

#[Signature('hub:create-user
    {--name= : Nome do usuário}
    {--email= : E-mail usado no login}
    {--password= : Senha (evite: fica no histórico do shell; sem ela, a senha é perguntada ou gerada)}')]
#[Description('Cria um usuário com o e-mail já verificado (o registro público está desligado)')]
class CreateUser extends Command
{
    public function handle(CreateNewUser $createNewUser): int
    {
        $interactive = $this->input->isInteractive();

        $name = $this->option('name') ?? ($interactive ? $this->ask('Nome') : null);
        $email = $this->option('email') ?? ($interactive ? $this->ask('E-mail') : null);

        $password = $this->option('password');
        $confirmation = $password;
        $generated = false;

        if ($password === null && $interactive) {
            $password = $this->secret('Senha');
            $confirmation = $this->secret('Confirme a senha');
        } elseif ($password === null) {
            $password = $confirmation = Str::password(24);
            $generated = true;
        }

        try {
            $user = $createNewUser->create([
                'name' => (string) $name,
                'email' => (string) $email,
                'password' => (string) $password,
                'password_confirmation' => (string) $confirmation,
            ]);
        } catch (ValidationException $exception) {
            foreach ($exception->validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user->forceFill(['email_verified_at' => now()])->save();

        $this->info("Usuário {$user->email} criado.");

        if ($generated) {
            $this->warn("Senha gerada: {$password}");
            $this->warn('Guarde agora: ela não será exibida de novo.');
        }

        return self::SUCCESS;
    }
}
