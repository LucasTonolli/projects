<?php

namespace App\Models;

use App\Concerns\RecordsActivity;
use App\Enums\ProjectHealth;
use App\Enums\ProjectStatus;
use Carbon\CarbonImmutable;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * Status changes only through the Actions in app/Actions/Projects.
 *
 * @property int $id
 * @property string $title
 * @property int|null $idea_id
 * @property string $goal
 * @property string $done_criteria
 * @property string|null $client_name
 * @property int $priority
 * @property CarbonImmutable|null $target_date
 * @property ProjectStatus $status
 * @property string|null $pause_reason
 * @property CarbonImmutable $started_at
 * @property CarbonImmutable|null $ended_at
 * @property string|null $learning
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read ProjectHealth|null $health
 * @property-read int|null $duration_in_days
 * @property-read array{done: int, total: int} $task_progress
 */
#[Fillable(['title', 'goal', 'done_criteria', 'client_name', 'priority', 'target_date'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, RecordsActivity;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'priority' => 'integer',
            'target_date' => 'date',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Idea, $this>
     */
    public function idea(): BelongsTo
    {
        return $this->belongsTo(Idea::class);
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class)->orderBy('position');
    }

    /**
     * "Próximo passo": the first open task by position.
     *
     * @return HasOne<Task, $this>
     */
    public function nextTask(): HasOne
    {
        return $this->hasOne(Task::class)->ofMany(
            ['position' => 'min'],
            fn (Builder $query) => $query->where('done', false),
        );
    }

    /**
     * @return MorphMany<Note, $this>
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'notable');
    }

    /**
     * @return MorphToMany<Tag, $this>
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    /**
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('status', ProjectStatus::Active);
    }

    /**
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function paused(Builder $query): void
    {
        $query->where('status', ProjectStatus::Paused);
    }

    /**
     * Completed and abandoned projects (the "Arquivo").
     *
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function archived(Builder $query): void
    {
        $query->whereIn('status', [ProjectStatus::Completed, ProjectStatus::Abandoned]);
    }

    /**
     * Adds tasks_count and done_tasks_count, used by the task_progress accessor.
     *
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function withTaskProgress(Builder $query): void
    {
        $query->withCount([
            'tasks',
            'tasks as done_tasks_count' => fn (Builder $tasks) => $tasks->where('done', true),
        ]);
    }

    /**
     * Calculated health of the active project; null for any other status.
     *
     * Order: overdue → no next step → cooling → on track.
     *
     * @return Attribute<ProjectHealth|null, never>
     */
    protected function health(): Attribute
    {
        return Attribute::get(fn (): ?ProjectHealth => $this->calculateHealth());
    }

    private function calculateHealth(): ?ProjectHealth
    {
        if ($this->status !== ProjectStatus::Active) {
            return null;
        }

        if ($this->target_date !== null && $this->target_date->lt(today())) {
            return ProjectHealth::Overdue;
        }

        if ($this->nextTask === null) {
            return ProjectHealth::NoNextStep;
        }

        $lastActivityAt = $this->lastActivity->created_at ?? $this->started_at;

        if ($lastActivityAt->lt(now()->subDays((int) config('hub.cooling_after_days')))) {
            return ProjectHealth::Cooling;
        }

        return ProjectHealth::OnTrack;
    }

    /**
     * Time to finish ("tempo de conclusão"): ended_at − started_at, in days.
     *
     * @return Attribute<int|null, never>
     */
    protected function durationInDays(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->ended_at === null
            ? null
            : (int) $this->started_at->startOfDay()->diffInDays($this->ended_at->startOfDay()));
    }

    /**
     * Uses the counts from withTaskProgress() when present.
     *
     * @return Attribute<array{done: int, total: int}, never>
     */
    protected function taskProgress(): Attribute
    {
        return Attribute::get(fn (): array => [
            'done' => (int) ($this->attributes['done_tasks_count'] ?? $this->tasks()->where('done', true)->count()),
            'total' => (int) ($this->attributes['tasks_count'] ?? $this->tasks()->count()),
        ]);
    }
}
