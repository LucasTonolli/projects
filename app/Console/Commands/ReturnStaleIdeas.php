<?php

namespace App\Console\Commands;

use App\Actions\Ideas\ReturnStaleIdeasToInbox;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('hub:return-stale-ideas')]
#[Description('Devolve para a caixa de entrada as ideias guardadas há mais tempo que o limite')]
class ReturnStaleIdeas extends Command
{
    public function handle(ReturnStaleIdeasToInbox $returnStaleIdeas): int
    {
        $count = $returnStaleIdeas->handle();

        $this->info("{$count} ideia(s) voltaram para a caixa de entrada.");

        return self::SUCCESS;
    }
}
