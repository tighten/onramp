<?php

/*
 * Smoke tests: load every page on desktop and mobile and fail on any
 * JavaScript error or console error.
 */

use App\Models\User;

dataset('devices', ['desktop', 'mobile']);

test('public pages load without javascript errors', function (string $device) {
    $module = seedBrowserContent();

    $pages = [
        '/en',
        '/es',
        '/en/glossary',
        '/en/modules',
        "/en/modules/{$module->slug}/free-resources",
        "/en/modules/{$module->slug}/paid-resources",
        '/en/tracks',
        '/en/use-of-data',
        '/en/login',
        '/en/password/reset',
    ];

    visit($pages)->on()->{$device}()->assertNoSmoke();
})->with('devices');

test('signed-in pages load without javascript errors', function (string $device) {
    $module = seedBrowserContent();
    $this->actingAs(User::factory()->create());

    $pages = [
        '/en',
        '/en/modules',
        "/en/modules/{$module->slug}/free-resources",
        '/en/new-resources',
        '/en/preferences',
        '/en/profile',
        '/en/wizard',
    ];

    visit($pages)->on()->{$device}()->assertNoSmoke();
})->with('devices');
