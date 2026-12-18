<?php

use App\Models\Resource;
use App\Models\SuggestedResource;
use App\Models\User;
use App\Notifications\SendExpiredResources;
use App\Notifications\SuggestedResourceSubmitted;
use App\Notifications\UserSignedUp;
use App\TightenSlack;

function slackPayload($notification): array
{
    return $notification->toSlack(new TightenSlack)->toArray();
}

function blocksOfType(array $payload, string $type): array
{
    return array_values(array_filter($payload['blocks'], fn ($block) => $block['type'] === $type));
}

test('user signed up notification includes the user details', function () {
    $user = User::factory()->create();

    $payload = slackPayload(new UserSignedUp($user, '127.0.0.1'));

    expect($payload['text'])->toBe('New user signup');
    expect(blocksOfType($payload, 'header')[0]['text']['text'])->toBe('New user signup');

    $fields = collect(blocksOfType($payload, 'section')[0]['fields']);

    expect($fields->pluck('type')->unique()->all())->toBe(['mrkdwn']);
    expect($fields->pluck('text')->all())->toBe([
        "*Name:*\n{$user->name}",
        "*Email:*\n{$user->email}",
        "*IP:*\n127.0.0.1",
    ]);
});

test('suggested resource notification includes the resource details and a nova link', function () {
    $suggestedResource = SuggestedResource::factory()->make(['type' => 'video']);

    $payload = slackPayload(new SuggestedResourceSubmitted($suggestedResource));

    expect($payload['text'])->toBe('New resource suggested!');

    [$fieldsSection, $linkSection] = blocksOfType($payload, 'section');

    expect(collect($fieldsSection['fields'])->pluck('text')->all())->toBe([
        "*Name:*\n{$suggestedResource->name}",
        "*Type:*\nVideo",
        "*URL:*\n{$suggestedResource->url}",
    ]);

    expect($linkSection['text'])->toBe([
        'type' => 'mrkdwn',
        'text' => sprintf('*<%s|View in Nova>*', url('/nova')),
    ]);
});

test('expired resources notification lists each resource as markdown', function () {
    Resource::factory()->count(3)->expired()->createQuietly();

    $payload = slackPayload(new SendExpiredResources(
        Resource::expired()->with('modules')->get()
    ));

    $sections = blocksOfType($payload, 'section');

    expect($sections)->toHaveCount(3);
    expect(collect($sections)->pluck('text.type')->unique()->all())->toBe(['mrkdwn']);
    expect($sections[0]['text']['text'])->toStartWith(':red_circle:');
    expect(blocksOfType($payload, 'context'))->toHaveCount(3);
    expect(blocksOfType($payload, 'divider'))->toHaveCount(3);
});

test('expired resources notification shows no overflow link at the report limit', function () {
    Resource::factory()->count(SendExpiredResources::REPORT_LIMIT)->expired()->createQuietly();

    $payload = slackPayload(new SendExpiredResources(
        Resource::expired()->with('modules')->get()
    ));

    expect(blocksOfType($payload, 'section'))->toHaveCount(SendExpiredResources::REPORT_LIMIT);
});

test('expired resources notification links to the remaining resources past the report limit', function () {
    Resource::factory()->count(SendExpiredResources::REPORT_LIMIT + 2)->expired()->createQuietly();

    $payload = slackPayload(new SendExpiredResources(
        Resource::expired()->with('modules')->get()
    ));

    $sections = blocksOfType($payload, 'section');

    expect($sections)->toHaveCount(SendExpiredResources::REPORT_LIMIT + 1);
    expect(end($sections)['text'])->toBe([
        'type' => 'mrkdwn',
        'text' => sprintf('*<%s|+ 2 more expired or expiring resources>*', url('/nova')),
    ]);
});
