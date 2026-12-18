<?php

use App\Models\Module;
use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Collection;

// The page renders a desktop and a mobile layout, so only count the cards
// that are visible at the current screen size.
const VISIBLE_MODULE_CARDS = '[data-testid="module-card"]:visible';

function createModules(int $count, string $skillLevel): Collection
{
    return Module::factory()->count($count)->create([
        'is_bonus' => false,
        'skill_level' => $skillLevel,
    ]);
}

test("signed-in learners see their track's modules and can switch to all modules", function () {
    $trackModules = createModules(2, Module::BEGINNER_SKILL_LEVEL);
    createModules(3, Module::BEGINNER_SKILL_LEVEL);

    $track = Track::factory()->create();
    $track->modules()->attach($trackModules);
    $this->actingAs(User::factory()->create(['track_id' => $track->id]));

    $page = visit('/en/modules')->on()->desktop()
        ->assertAriaAttribute('@show-my-modules', 'pressed', 'true');

    eventually(fn () => $page->assertCount(VISIBLE_MODULE_CARDS, 2));

    $page->click('@show-all-modules')
        ->assertAriaAttribute('@show-all-modules', 'pressed', 'true');

    eventually(fn () => $page->assertCount(VISIBLE_MODULE_CARDS, 5));
});

test('on mobile, each skill level is a tab', function () {
    createModules(2, Module::BEGINNER_SKILL_LEVEL);
    createModules(3, Module::INTERMEDIATE_SKILL_LEVEL);

    $page = visit('/en/modules')->on()->mobile()
        ->assertAttribute('[role="tab"] >> nth=0', 'aria-selected', 'true');

    eventually(fn () => $page->assertCount(VISIBLE_MODULE_CARDS, 2));

    $page->click('[role="tab"] >> nth=1')
        ->assertAttribute('[role="tab"] >> nth=1', 'aria-selected', 'true');

    eventually(fn () => $page->assertCount(VISIBLE_MODULE_CARDS, 3));
});

test('on desktop, every skill level is shown at once', function () {
    createModules(2, Module::BEGINNER_SKILL_LEVEL);
    createModules(3, Module::INTERMEDIATE_SKILL_LEVEL);

    $page = visit('/en/modules')->on()->desktop();

    eventually(fn () => $page->assertCount(VISIBLE_MODULE_CARDS, 5));
});
