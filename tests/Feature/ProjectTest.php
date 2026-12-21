<?php

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Note;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page from every project route', function (string $method, string $route, Closure $parameter) {
    $project = Project::factory()->active()->create();
    $task = Task::factory()->for($project)->create();
    $note = Note::factory()->create(['notable_id' => $project->id]);

    $response = $this->{$method}(route($route, $parameter($project, $task, $note)));

    $response->assertRedirect(route('login'));
})->with([
    'show' => ['get', 'projects.show', fn (Project $project) => $project],
    'pause' => ['post', 'projects.pause', fn (Project $project) => $project],
    'resume' => ['post', 'projects.resume', fn (Project $project) => $project],
    'close' => ['post', 'projects.close', fn (Project $project) => $project],
    'add task' => ['post', 'projects.tasks.store', fn (Project $project) => $project],
    'reorder tasks' => ['put', 'projects.tasks.order', fn (Project $project) => $project],
    'reopen task' => ['post', 'tasks.reopen', fn (Project $project, Task $task) => $task],
    'create note' => ['post', 'projects.notes.store', fn (Project $project) => $project],
    'update note' => ['put', 'notes.update', fn (Project $project, Task $task, Note $note) => $note],
]);

test('the project page renders the header, tasks, notes, history and tag options', function () {
    $this->travelTo('2026-12-19 18:00:00');
    $project = Project::factory()->active()->create([
        'title' => 'Refazer o checkout',
        'goal' => 'Reduzir o abandono no checkout.',
        'done_criteria' => 'Checkout em uma etapa publicado.',
        'client_name' => 'Loja Aurora',
        'target_date' => '2027-01-15',
        'started_at' => '2026-12-01 09:00:00',
    ]);
    $doneEarlier = Task::factory()->for($project)->create(['position' => 1, 'done' => true, 'done_at' => '2026-12-10 10:00:00']);
    $doneLater = Task::factory()->for($project)->create(['position' => 2, 'done' => true, 'done_at' => '2026-12-12 10:00:00']);
    $nextStep = Task::factory()->for($project)->create(['position' => 3, 'title' => 'Mapear os campos obrigatórios']);
    $afterNext = Task::factory()->for($project)->create(['position' => 4]);
    $spec = Tag::factory()->create(['name' => 'spec', 'color' => 'info']);
    $alpha = Tag::factory()->create(['name' => 'alpha', 'color' => 'success']);
    $olderNote = Note::factory()->create(['notable_id' => $project->id, 'updated_at' => '2026-12-05 10:00:00']);
    $newerNote = Note::factory()->hasAttached($spec)->create([
        'notable_id' => $project->id,
        'title' => 'Decisão de pagamento',
        'type' => 'decision',
        'content' => "# Pix primeiro\n\nCartão depois.",
        'updated_at' => '2026-12-18 09:00:00',
    ]);
    Note::factory()->create(['notable_id' => Project::factory()->paused()]);
    $olderEvent = Activity::factory()->create(['subject_id' => $project->id, 'type' => ActivityType::TaskCompleted, 'description' => 'Revisar o fluxo', 'created_at' => '2026-12-12 10:00:00']);
    $newerEvent = Activity::factory()->create(['subject_id' => $project->id, 'type' => ActivityType::NoteUpdated, 'description' => 'Decisão de pagamento', 'created_at' => '2026-12-18 09:00:00']);

    $response = $this->actingAs(User::factory()->create())->get(route('projects.show', $project));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Projects/Show')
        ->where('project', [
            'id' => $project->id,
            'title' => 'Refazer o checkout',
            'status' => 'active',
            'health' => 'on_track',
            'goal' => 'Reduzir o abandono no checkout.',
            'doneCriteria' => 'Checkout em uma etapa publicado.',
            'clientName' => 'Loja Aurora',
            'targetDate' => '2027-01-15',
            'startedAt' => '2026-12-01T09:00:00+00:00',
            'endedAt' => null,
            'durationInDays' => null,
            'learning' => null,
            'pauseReason' => null,
        ])
        ->where('openTasks', [
            ['id' => $nextStep->id, 'title' => 'Mapear os campos obrigatórios', 'doneAt' => null],
            ['id' => $afterNext->id, 'title' => $afterNext->title, 'doneAt' => null],
        ])
        ->where('doneTasks.0.id', $doneLater->id)
        ->where('doneTasks.0.doneAt', '2026-12-12T10:00:00+00:00')
        ->where('doneTasks.1.id', $doneEarlier->id)
        ->where('progress', ['done' => 2, 'total' => 4])
        ->has('notes', 2)
        ->where('notes.0', [
            'id' => $newerNote->id,
            'title' => 'Decisão de pagamento',
            'type' => 'decision',
            'tags' => [['id' => $spec->id, 'name' => 'spec', 'color' => 'info']],
            'content' => "# Pix primeiro\n\nCartão depois.",
            'contentHtml' => "<h1>Pix primeiro</h1>\n<p>Cartão depois.</p>\n",
            'updatedAt' => '2026-12-18T09:00:00+00:00',
        ])
        ->where('notes.1.id', $olderNote->id)
        ->where('history', [
            ['id' => $newerEvent->id, 'type' => 'note_updated', 'label' => 'Nota editada', 'description' => 'Decisão de pagamento', 'createdAt' => '2026-12-18T09:00:00+00:00'],
            ['id' => $olderEvent->id, 'type' => 'task_completed', 'label' => 'Tarefa concluída', 'description' => 'Revisar o fluxo', 'createdAt' => '2026-12-12T10:00:00+00:00'],
        ])
        ->where('tags', [
            ['id' => $alpha->id, 'name' => 'alpha', 'color' => 'success'],
            ['id' => $spec->id, 'name' => 'spec', 'color' => 'info'],
        ])
        ->where('activeProject', null)
    );
});

test('a paused project has no health and shows the other active project', function () {
    $active = Project::factory()->active()->create(['title' => 'Refazer o checkout']);
    $paused = Project::factory()->paused('Esperando o cliente.')->create();

    $response = $this->actingAs(User::factory()->create())->get(route('projects.show', $paused));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('project.status', 'paused')
        ->where('project.health', null)
        ->where('project.pauseReason', 'Esperando o cliente.')
        ->where('activeProject', ['id' => $active->id, 'title' => 'Refazer o checkout'])
    );
});

test('an archived project shows its outcome, duration and learning', function () {
    $this->travelTo('2026-12-19 18:00:00');
    $project = Project::factory()->completed(durationInDays: 12)->create(['learning' => 'Validar antes com o cliente.']);

    $response = $this->actingAs(User::factory()->create())->get(route('projects.show', $project));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('project.status', 'completed')
        ->where('project.health', null)
        ->where('project.endedAt', '2026-12-19T18:00:00+00:00')
        ->where('project.durationInDays', 12)
        ->where('project.learning', 'Validar antes com o cliente.')
    );
});

test('the rendered markdown strips raw html and unsafe links', function () {
    $project = Project::factory()->active()->create();
    Note::factory()->create([
        'notable_id' => $project->id,
        'content' => "Texto <script>alert('x')</script> [link](javascript:alert(1))",
    ]);

    $response = $this->actingAs(User::factory()->create())->get(route('projects.show', $project));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('notes.0.contentHtml', fn (string $html) => ! str_contains($html, '<script') && ! str_contains($html, 'javascript:'))
    );
});

test('a missing project returns 404', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('projects.show', 999));

    $response->assertNotFound();
});
