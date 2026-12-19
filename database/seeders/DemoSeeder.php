<?php

namespace Database\Seeders;

use App\Actions\Ideas\CaptureIdea;
use App\Actions\Ideas\DiscardIdea;
use App\Actions\Ideas\PromoteIdea;
use App\Actions\Ideas\StoreIdea;
use App\Actions\Notes\CreateNote;
use App\Actions\Projects\AbandonProject;
use App\Actions\Projects\CompleteProject;
use App\Actions\Projects\ResumeProject;
use App\Actions\Tasks\AddTask;
use App\Actions\Tasks\CompleteTask;
use App\Enums\NoteType;
use App\Enums\PromotionMode;
use App\Models\Idea;
use App\Models\Project;
use App\Models\Tag;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Seeder;

/**
 * Sample data matching the screens in design/. Everything goes through the
 * real Actions at simulated moments, relative to today, so the history is
 * consistent and the active project stays "Em dia".
 */
class DemoSeeder extends Seeder
{
    private CarbonImmutable $today;

    private CarbonImmutable $now;

    public function __construct(
        private CaptureIdea $captureIdea,
        private StoreIdea $storeIdea,
        private DiscardIdea $discardIdea,
        private PromoteIdea $promoteIdea,
        private ResumeProject $resumeProject,
        private CompleteProject $completeProject,
        private AbandonProject $abandonProject,
        private AddTask $addTask,
        private CompleteTask $completeTask,
        private CreateNote $createNote,
    ) {}

    public function run(): void
    {
        $previousTestNow = CarbonImmutable::getTestNow();
        $this->now = CarbonImmutable::now();
        $this->today = $this->now->startOfDay();

        try {
            $this->seedArchive();
            $this->seedPausedProjects();
            $this->seedActiveProject();
            $this->seedStoredIdeas();
            $this->seedDiscardedIdeas();
            $this->seedInbox();
        } finally {
            Carbon::setTestNow($previousTestNow);
            CarbonImmutable::setTestNow($previousTestNow);
        }
    }

    /**
     * "Criar um tema base WordPress" (abandonado, 9 dias) and
     * "Padronizar deploy no Laravel" (concluído, 18 dias).
     */
    private function seedArchive(): void
    {
        $theme = $this->at(52, '10:00', fn (): Idea => $this->capture('Criar um tema base WordPress', ['WordPress'], 2));
        $themeProject = $this->at(49, '09:00', fn (): Project => $this->promoteIdea->handle($theme, [
            'goal' => 'Ter um tema base para iniciar sites de clientes mais rápido.',
            'done_criteria' => 'Publicar um site de cliente usando o tema base.',
            'first_task' => 'Listar os blocos usados nos últimos sites',
        ]));
        $this->addTasks($themeProject, 49, ['Montar o tema filho', 'Documentar a instalação']);

        $deploy = $this->at(43, '14:00', fn (): Idea => $this->capture('Padronizar deploy no Laravel', ['Laravel', 'Automação'], 3));
        $deployProject = $this->at(41, '09:30', fn (): Project => $this->promoteIdea->handle($deploy, [
            'goal' => 'Fazer todo deploy Laravel seguir o mesmo roteiro.',
            'done_criteria' => 'Dois projetos publicados com o mesmo script, incluindo rollback.',
            'first_task' => 'Escrever o script de deploy',
        ], PromotionMode::CreatePaused));
        $this->addTasks($deployProject, 41, ['Testar o rollback', 'Aplicar no segundo projeto']);

        $this->at(40, '11:00', fn () => $this->abandonProject->handle(
            $themeProject,
            'Um padrão de blocos resolve mais casos do que um tema inteiro.',
        ));
        $this->at(40, '11:05', fn () => $this->resumeProject->handle($deployProject));
        $this->completeAllTasks($deployProject, [35, 30, 24]);
        $this->at(23, '18:00', fn () => $this->completeProject->handle(
            $deployProject,
            'Testar o rollback cedo tornou o deploy mais previsível.',
        ));
    }

    /**
     * "Revisar portfólio" and "Organizar snippets Laravel", both paused.
     */
    private function seedPausedProjects(): void
    {
        $portfolio = $this->at(25, '20:00', fn (): Idea => $this->capture('Revisar portfólio', ['pessoal'], 2));
        $portfolioProject = $this->at(20, '09:00', fn (): Project => $this->promoteIdea->handle($portfolio, [
            'goal' => 'Mostrar os projetos recentes no portfólio.',
            'done_criteria' => 'Portfólio publicado com três estudos de caso novos.',
            'first_task' => 'Escolher os três projetos',
        ]));
        $this->addTasks($portfolioProject, 20, ['Escrever o estudo de caso do checkout', 'Atualizar as capturas de tela']);
        $this->at(18, '17:00', fn () => $this->completeTask->handle($portfolioProject->tasks()->firstOrFail()));

        $snippets = $this->at(17, '21:00', fn (): Idea => $this->capture('Organizar snippets Laravel', ['Laravel', 'estudo'], 2));
        $snippetsProject = $this->at(15, '10:00', fn (): Project => $this->promoteIdea->handle($snippets, [
            'goal' => 'Ter os snippets que mais uso num lugar só.',
            'done_criteria' => 'Snippets organizados por tema e acessíveis no editor.',
            'first_task' => 'Juntar os snippets espalhados',
            'pause_reason' => 'Portfólio pode esperar; snippets ajudam no dia a dia.',
        ], PromotionMode::PauseCurrent));
        $this->addTasks($snippetsProject, 15, ['Separar por tema', 'Configurar no editor']);
    }

    /**
     * "Refazer o checkout": active, 3 of 8 tasks done, next step
     * "Mapear os campos obrigatórios", one decision note.
     */
    private function seedActiveProject(): void
    {
        $idea = $this->at(6, '19:30', fn (): Idea => $this->capture('Refazer o checkout', ['cliente'], 3));
        $project = $this->at(4, '09:08', fn (): Project => $this->promoteIdea->handle($idea, [
            'goal' => 'Reduzir etapas da compra.',
            'done_criteria' => 'Finalizar uma compra de teste em até duas etapas, com Pix e cartão.',
            'first_task' => 'Revisar o fluxo atual de compra',
            'pause_reason' => 'O checkout tem prazo do cliente; snippets ficam para depois.',
        ], PromotionMode::PauseCurrent));

        $this->addTasks($project, 4, [
            'Listar os meios de pagamento aceitos',
            'Definir as etapas do novo checkout',
            'Mapear os campos obrigatórios',
            'Redesenhar o formulário de endereço',
            'Implementar a etapa de pagamento',
            'Validar Pix e cartão em staging',
            'Testar o fluxo completo no celular',
        ]);

        $tasks = $project->tasks()->get()->keyBy('position');
        $this->at(3, '11:40', fn () => $this->completeTask->handle($tasks[2]));
        $this->at(2, '15:10', fn () => $this->completeTask->handle($tasks[3]));

        $this->at(1, '15:45', function () use ($project): void {
            $this->createNote->handle($project, [
                'title' => 'Decisões do checkout',
                'type' => NoteType::Decision->value,
                'content' => <<<'MD'
                    ## Validação no ambiente de staging

                    - Pedir CPF quando o meio de pagamento exigir.
                    - Manter o endereço de entrega e a cobrança na mesma etapa.
                    MD,
                'tag_ids' => [$this->tag('checkout-validation')->id],
            ]);
        });

        $this->at(1, '16:20', fn () => $this->completeTask->handle($tasks[1]));
    }

    /**
     * 12 stored ideas; the 4 most recent were stored during this week's review.
     */
    private function seedStoredIdeas(): void
    {
        $stored = [
            // [title, tags, excitement, captured days ago, stored days ago]
            ['Biblioteca de componentes Vue', ['SaaS'], 3, 82, 80],
            ['Monitor de uptime caseiro', ['Automação'], 1, 75, 70],
            ['Checklist de acessibilidade', ['UX'], 2, 64, 60],
            ['Starter de landing page', ['WordPress'], 1, 50, 45],
            ['Série de posts sobre Inertia', ['conteúdo', 'Laravel'], 2, 40, 33],
            ['Dashboard de finanças pessoais', ['pessoal'], 3, 30, 26],
            ['Guia de estilo de commits', ['estudo'], 1, 22, 19],
            ['CLI para criar worktrees', ['Automação'], 2, 14, 11],
            ['Plugin de SEO simples', ['WordPress'], 2, 9, 5],
            ['Roteiro de onboarding', ['UX'], 1, 8, 3],
            ['Kit de blocos reutilizáveis', ['WordPress'], 3, 7, 3],
            ['Gerar dados de teste', ['Laravel', 'Automação'], 2, 6, 3],
        ];

        foreach ($stored as $index => [$title, $tags, $excitement, $capturedDaysAgo, $storedDaysAgo]) {
            $idea = $this->at($capturedDaysAgo, '20:00', fn (): Idea => $this->capture($title, $tags, $excitement));
            $this->at($storedDaysAgo, sprintf('10:%02d', $index), fn () => $this->storeIdea->handle($idea));
        }
    }

    private function seedDiscardedIdeas(): void
    {
        $discarded = [
            ['App de hábitos', ['pessoal'], 'Fora do escopo do Hub; fica num app específico.', 10, 3],
            ['Migrar o blog para outro CMS', ['conteúdo'], 'O custo não compensa agora.', 9, 3],
        ];

        foreach ($discarded as [$title, $tags, $reason, $capturedDaysAgo, $discardedDaysAgo]) {
            $idea = $this->at($capturedDaysAgo, '21:00', fn (): Idea => $this->capture($title, $tags));
            $this->at($discardedDaysAgo, '10:30', fn () => $this->discardIdea->handle($idea, $reason));
        }
    }

    /**
     * 7 ideas to triage. Newest first: "Testar Pix no ambiente de staging"
     * (today), then "Criar checklist de publicação".
     */
    private function seedInbox(): void
    {
        $inbox = [
            // [title, tags, excitement, days ago, time]
            ['Newsletter mensal de estudos', ['conteúdo', 'estudo'], null, 6, '22:10'],
            ['Curso curto de testes com Pest', ['estudo', 'Laravel'], 2, 5, '08:15'],
            ['Automatizar backup do banco', ['Automação'], 2, 4, '18:40'],
            ['Painel de métricas do blog', ['conteúdo'], 1, 3, '21:05'],
            ['Template de proposta para clientes', ['cliente'], null, 2, '12:30'],
            ['Criar checklist de publicação', ['WordPress'], 2, 1, '17:50'],
            ['Testar Pix no ambiente de staging', ['WordPress'], 3, 0, '08:30'],
        ];

        foreach ($inbox as [$title, $tags, $excitement, $daysAgo, $time]) {
            $this->at($daysAgo, $time, fn (): Idea => $this->capture($title, $tags, $excitement));
        }
    }

    /**
     * @param  list<string>  $tags
     */
    private function capture(string $title, array $tags = [], ?int $excitement = null): Idea
    {
        return $this->captureIdea->handle([
            'title' => $title,
            'excitement' => $excitement,
            'tag_ids' => array_map(fn (string $name): int => $this->tag($name)->id, $tags),
        ]);
    }

    /**
     * @param  list<string>  $titles
     */
    private function addTasks(Project $project, int $daysAgo, array $titles): void
    {
        foreach ($titles as $index => $title) {
            $this->at($daysAgo, sprintf('09:%02d', 20 + $index), fn () => $this->addTask->handle($project, $title));
        }
    }

    /**
     * @param  list<int>  $daysAgo  One moment per task, in position order.
     */
    private function completeAllTasks(Project $project, array $daysAgo): void
    {
        foreach ($project->tasks()->get()->values() as $index => $task) {
            $this->at($daysAgo[$index], '16:00', fn () => $this->completeTask->handle($task));
        }
    }

    /**
     * Fixed tags come from TagSeeder; any other name becomes a free tag.
     */
    private function tag(string $name): Tag
    {
        return Tag::query()->firstOrCreate(['name' => $name], ['color' => 'secondary', 'is_fixed' => false]);
    }

    /**
     * Run the callback with "now" frozen at the given day and time (never in the future).
     *
     * @template TReturn
     *
     * @param  Closure(): TReturn  $callback
     * @return TReturn
     */
    private function at(int $daysAgo, string $time, Closure $callback): mixed
    {
        [$hour, $minute] = array_map('intval', explode(':', $time));

        $moment = $this->today->subDays($daysAgo)->setTime($hour, $minute)->min($this->now);

        Carbon::setTestNow($moment);
        CarbonImmutable::setTestNow($moment);

        return $callback();
    }
}
