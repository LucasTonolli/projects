<?php

namespace App\Actions\Projects;

use App\Enums\ProjectStatus;
use App\Exceptions\ActiveProjectLimitReachedException;
use App\Models\Project;

/**
 * Frees a slot for a project about to become active, respecting
 * config('hub.max_active_projects'). Must run inside a transaction.
 */
class ActiveProjectSlot
{
    public function __construct(private PauseProject $pauseProject) {}

    public function limit(): int
    {
        return max(1, (int) config('hub.max_active_projects'));
    }

    /**
     * Locks the active rows, then counts them: PostgreSQL does not allow
     * FOR UPDATE together with an aggregate such as count().
     */
    public function hasRoom(): bool
    {
        $lockedActiveIds = Project::query()->active()->lockForUpdate()->pluck('id')->all();

        return count($lockedActiveIds) < $this->limit();
    }

    /**
     * Ensure there is room for one more active project.
     *
     * With $swap, the project to pause is $replacing or, when the limit is 1,
     * the current active one. Without $swap a full limit is an error.
     */
    public function claim(Project $incoming, bool $swap, ?Project $replacing = null, ?string $pauseReason = null): void
    {
        if ($this->hasRoom()) {
            return;
        }

        if (! $swap) {
            throw ActiveProjectLimitReachedException::make($this->limit());
        }

        $replacing ??= $this->limit() === 1 ? Project::query()->active()->first() : null;

        if ($replacing === null || $replacing->status !== ProjectStatus::Active) {
            throw ActiveProjectLimitReachedException::make($this->limit());
        }

        $this->pauseProject->handle(
            $replacing,
            $pauseReason ?: "Pausado para ativar «{$incoming->title}».",
        );
    }
}
