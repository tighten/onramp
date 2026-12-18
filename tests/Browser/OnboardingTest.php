<?php

use App\Models\Track;
use App\Models\User;
use App\OperatingSystem;

test('a new learner can complete the getting started wizard', function () {
    $tracks = Track::factory()->count(2)->create();
    $user = User::factory()->create(['track_id' => null, 'preferences' => []]);
    $this->actingAs($user);

    $page = visit('/en/wizard')
        ->select('locale', 'es')
        ->select('os', OperatingSystem::LINUX)
        ->select('track', (string) $tracks->last()->id)
        ->click('@wizard-submit');

    eventually(fn () => $page->assertPathIs('/es/modules'));

    $user->refresh();
    expect($user->track_id)->toBe($tracks->last()->id)
        ->and($user->preferences->locale)->toBe('es')
        ->and($user->preferences->{'operating-system'})->toBe(OperatingSystem::LINUX);
});

test('a learner can update their preferences', function () {
    $tracks = Track::factory()->count(2)->create();
    $user = User::factory()->create([
        'track_id' => $tracks->first()->id,
        'is_subscriber' => false,
        'preferences' => [
            'resource-language' => 'local',
            'operating-system' => OperatingSystem::MACOS,
        ],
    ]);
    $this->actingAs($user);

    $page = visit('/en/preferences')
        ->click('#lang_pref_all')
        ->select('operating-system', OperatingSystem::WINDOWS)
        ->select('track', (string) $tracks->last()->id)
        ->check('digest-subscriber')
        ->click('@preferences-submit');

    eventually(fn () => expect($user->fresh()->is_subscriber)->toBeTrue());

    $user->refresh();
    expect($user->track_id)->toBe($tracks->last()->id)
        ->and($user->preferences->{'resource-language'})->toBe('all')
        ->and($user->preferences->{'operating-system'})->toBe(OperatingSystem::WINDOWS);

    // The saved values are shown when the page is opened again.
    $page->navigate('/en/preferences')
        ->assertChecked('#lang_pref_all')
        ->assertChecked('digest-subscriber')
        ->assertSelected('operating-system', OperatingSystem::WINDOWS)
        ->assertSelected('track', (string) $tracks->last()->id);
});
