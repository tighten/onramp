<?php

use App\Models\User;

test('the mobile menu opens', function () {
    visit('/en')->on()->mobile()
        ->assertAriaAttribute('@mobile-menu-toggle', 'expanded', 'false')
        ->assertMissing('@mobile-menu')
        ->click('@mobile-menu-toggle')
        ->assertAriaAttribute('@mobile-menu-toggle', 'expanded', 'true')
        ->assertVisible('@mobile-menu');
});

test('the account menu opens for a signed-in user', function () {
    $this->actingAs(User::factory()->create());

    visit('/en')->on()->desktop()
        ->assertAriaAttribute('@account-menu-toggle', 'expanded', 'false')
        ->assertMissing('@account-menu')
        ->click('@account-menu-toggle')
        ->assertAriaAttribute('@account-menu-toggle', 'expanded', 'true')
        ->assertVisible('@account-menu');
});

test('the language can be switched on desktop', function () {
    visit('/en')->on()->desktop()
        ->click('@language-switcher-toggle')
        ->assertAriaAttribute('@language-switcher-toggle', 'expanded', 'true')
        ->click('@language-option-es')
        ->assertPathBeginsWith('/es');
});

test('the language can be switched from the mobile menu', function () {
    // The switcher is also included (hidden) in the desktop header, so target
    // the copy that is visible inside the mobile menu.
    $toggle = '[data-testid="mobile-language-switcher-toggle"]:visible';

    visit('/en')->on()->mobile()
        ->click('@mobile-menu-toggle')
        ->click($toggle)
        ->assertAriaAttribute($toggle, 'expanded', 'true')
        ->click('[data-testid="mobile-language-option-es"]:visible')
        ->assertPathBeginsWith('/es');
});
