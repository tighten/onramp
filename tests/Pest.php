<?php

use App\Models\Module;
use App\Models\Skill;
use App\Models\Term;
use App\Models\Track;
use App\Models\User;
use App\OperatingSystem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Pest\Browser\Execution;
use Tests\BrowserTestCase;
use Tests\TestCase;

uses(TestCase::class)->in('Unit');
uses(RefreshDatabase::class)->in('Unit');

uses(BrowserTestCase::class)->in('Browser');
uses(RefreshDatabase::class)->in('Browser');

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

/** @link https://pestphp.com/docs/configuring-tests */

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

/** @link https://pestphp.com/docs/custom-expectations */

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/** @link https://pestphp.com/docs/custom-helpers */

/*
|--------------------------------------------------------------------------
| Browser test helpers
|--------------------------------------------------------------------------
*/

function seedBrowserContent(): Module
{
    $track = Track::factory()->create();
    $modules = Module::factory()->count(3)->create();
    $track->modules()->attach($modules);

    $modules->each(function (Module $module) {
        $resources = collect([true, false])->map(fn (bool $isFree) => App\Models\Resource::factory()->createQuietly([
            'is_free' => $isFree,
            'language' => 'en',
            'os' => OperatingSystem::ANY,
            'type' => App\Models\Resource::VIDEO_TYPE,
            'is_bonus' => false,
        ]));

        $module->resources()->attach($resources);
        Skill::factory()->count(2)->create(['module_id' => $module->id]);

        Term::factory()->create()->resources()->attach($resources->first());
    });

    return $modules->first();
}

/**
 * Retry an expectation until it passes or the browser timeout is reached.
 * Use it to wait for background requests (e.g. a click that saves via axios)
 * to land in the database.
 */
function eventually(callable $expectation): mixed
{
    return Execution::instance()->waitForExpectation($expectation);
}

/**
 * Create a signed-in learner whose track includes the given module, which is
 * what unlocks the completion controls on the module page.
 */
function signInLearnerFor(Module $module, array $attributes = []): User
{
    $user = User::factory()->create([
        'track_id' => $module->tracks()->first()->id,
        ...$attributes,
    ]);

    test()->actingAs($user);

    return $user;
}
