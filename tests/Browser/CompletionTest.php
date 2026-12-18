<?php

use App\Models\Resource;

test('a learner can mark a module complete and undo it', function () {
    $module = seedBrowserContent();
    $user = signInLearnerFor($module);

    $page = visit("/en/modules/{$module->slug}/free-resources");

    $page->assertAriaAttribute('@module-completion-toggle', 'pressed', 'false')
        ->click('@module-completion-toggle')
        ->assertAriaAttribute('@module-completion-toggle', 'pressed', 'true');

    eventually(fn () => expect($user->completions()->where('completable_id', $module->id)->exists())->toBeTrue());

    $page->click('@module-completion-toggle')
        ->assertAriaAttribute('@module-completion-toggle', 'pressed', 'false');

    eventually(fn () => expect($user->completions()->where('completable_id', $module->id)->exists())->toBeFalse());
});

test('a module completion is still shown after reloading the page', function () {
    $module = seedBrowserContent();
    $user = signInLearnerFor($module);
    $user->completions()->create([
        'completable_id' => $module->id,
        'completable_type' => $module->getMorphClass(),
    ]);

    visit("/en/modules/{$module->slug}/free-resources")
        ->assertAriaAttribute('@module-completion-toggle', 'pressed', 'true');
});

test('a learner can mark a resource complete', function (string $device) {
    $module = seedBrowserContent();
    $user = signInLearnerFor($module);

    // Resources are listed twice (a mobile list and a desktop list), so
    // target whichever copy is visible at this screen size.
    $checkbox = '[data-testid="resource-completion-toggle"]:visible';

    visit("/en/modules/{$module->slug}/free-resources")
        ->on()->{$device}()
        ->assertAriaAttribute($checkbox, 'checked', 'false')
        ->click($checkbox)
        ->assertAriaAttribute($checkbox, 'checked', 'true');

    eventually(fn () => expect(
        $user->completions()->where('completable_type', (new Resource)->getMorphClass())->count()
    )->toBe(1));
})->with(['desktop', 'mobile']);

test('a learner can mark a skill complete', function () {
    $module = seedBrowserContent();
    $user = signInLearnerFor($module);

    $skill = '[data-testid="skill-completion-toggle"]:visible >> nth=0';

    visit("/en/modules/{$module->slug}/free-resources")
        ->assertAttribute($skill, 'aria-pressed', 'false')
        ->click($skill)
        ->assertAttribute($skill, 'aria-pressed', 'true');

    eventually(fn () => expect($user->skillCompletions()->count())->toBe(1));
});
