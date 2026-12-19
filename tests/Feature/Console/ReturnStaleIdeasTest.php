<?php

use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Models\Idea;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;

it('returns ideas stored for more than 90 days to the inbox', function () {
    $this->freezeTime();
    $stale = Idea::factory()->stored(daysAgo: 91)->create();
    $recent = Idea::factory()->stored(daysAgo: 89)->create();
    $oldDiscarded = Idea::factory()->discarded()->create(['created_at' => now()->subDays(200)]);

    $this->artisan('hub:return-stale-ideas')
        ->expectsOutput('1 ideia(s) voltaram para a caixa de entrada.')
        ->assertSuccessful();

    expect($stale->fresh())
        ->status->toBe(IdeaStatus::Inbox)
        ->stored_at->toBeNull();
    expect($stale->activities()->pluck('type')->all())->toBe([ActivityType::IdeaReturnedToInbox]);
    expect($recent->fresh()->status)->toBe(IdeaStatus::Stored);
    expect($oldDiscarded->fresh()->status)->toBe(IdeaStatus::Discarded);
});

it('uses the configured number of days', function () {
    config(['hub.stale_stored_idea_days' => 30]);
    $idea = Idea::factory()->stored(daysAgo: 31)->create();

    $this->artisan('hub:return-stale-ideas')->assertSuccessful();

    expect($idea->fresh()->status)->toBe(IdeaStatus::Inbox);
});

it('is scheduled to run daily', function () {
    $events = collect(app(Schedule::class)->events())
        ->filter(fn (Event $event): bool => str_contains((string) $event->command, 'hub:return-stale-ideas'));

    expect($events)->toHaveCount(1);
    expect($events->first()->expression)->toBe('0 0 * * *');
});
