<?php

declare(strict_types=1);

use App\Models\Module;
use App\Models\Resource;
use App\Models\Term;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class);
uses(RefreshDatabase::class);

test('glossary page shows related resources', function () {
    $currentLocale = 'en';
    $module = Module::factory()->create();
    $resource = Resource::factory()->create(['language' => $currentLocale]);
    $otherResource = Resource::factory()->create(['language' => $currentLocale]);
    $term = Term::factory()->create();

    $module->resources()->save($resource);
    $term->resources()->save($resource);

    expect($term->fresh()->resources->pluck('id'))->toContain($resource->id);

    $response = $this->get("/{$currentLocale}/glossary");
    $response->assertSee($resource->name);
    $response->assertDontSee($otherResource->name);
});

test('glossary page hides related resources not in the current locale', function () {
    $currentLocale = 'en';
    $module = Module::factory()->create();
    $englishResource = Resource::factory()->create(['language' => $currentLocale]);
    $spanishResource = Resource::factory()->create(['language' => 'es']);
    $term = Term::factory()->create();

    $module->resources()->saveMany([$englishResource, $spanishResource]);
    $term->resources()->saveMany([$englishResource, $spanishResource]);

    expect($term->fresh()->resources->pluck('id'))->toContain($englishResource->id);
    expect($term->fresh()->resources->pluck('id'))->toContain($spanishResource->id);
    $this->assertNotContains($spanishResource->id, $term->fresh()->resourcesForCurrentSession()->pluck('resources.id'));

    $response = $this->get("/{$currentLocale}/glossary");
    $response->assertSee($englishResource->name);
    $response->assertDontSee($spanishResource->name);
});

test('glossary page query count does not grow with terms or resources', function () {
    $createTermsWithResources = function (int $count) {
        Term::factory()->count($count)->create()->each(function (Term $term) {
            $resources = Resource::factory()->count(2)->create(['language' => 'en']);
            Module::factory()->create()->resources()->saveMany($resources);
            $term->resources()->saveMany($resources);
        });
    };

    $countQueries = function () {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/en/glossary')->assertOk();
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    };

    $createTermsWithResources(1);
    $queriesForOneTerm = $countQueries();

    $createTermsWithResources(4);

    expect($countQueries())->toBe($queriesForOneTerm);
});

test('glossary page lists each related term once', function () {
    $term = Term::factory()->create();
    $relatedTerm = Term::factory()->create();
    $term->relatedTerms()->attach($relatedTerm);

    $html = $this->get('/en/glossary')->assertOk()->getContent();

    expect(substr_count($html, 'data-testid="related-term"'))->toBe(1);
});
