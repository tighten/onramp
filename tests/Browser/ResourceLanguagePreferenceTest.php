<?php

test('a learner can change which resource languages they see', function () {
    $module = seedBrowserContent();
    $user = signInLearnerFor($module, [
        'preferences' => ['resource-language' => 'local'],
    ]);

    $page = visit("/en/modules/{$module->slug}/free-resources")
        ->assertAriaAttribute('@resource-language-local', 'pressed', 'true')
        ->assertAriaAttribute('@resource-language-all', 'pressed', 'false')
        ->click('@resource-language-all');

    eventually(fn () => expect($user->fresh()->preferences->{'resource-language'} ?? null)->toBe('all'));

    // The choice is saved, so it is still selected after the page reloads.
    $page->navigate("/en/modules/{$module->slug}/free-resources")
        ->assertAriaAttribute('@resource-language-all', 'pressed', 'true')
        ->assertAriaAttribute('@resource-language-local', 'pressed', 'false');
});
