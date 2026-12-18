{{--
    Renders an icon from resources/svg/icons/{name}.svg.
    Any attributes (class, x-bind:class, etc.) are added to the <svg> element.
    Icons are decorative (aria-hidden) unless an aria-label is given.
--}}
@props(['name'])

@php
    throw_unless(
        preg_match('/^[a-z0-9-]+$/', $name),
        InvalidArgumentException::class,
        "Invalid icon name [{$name}].",
    );

    $path = resource_path("svg/icons/{$name}.svg");

    throw_unless(is_file($path), InvalidArgumentException::class, "Icon [{$name}] does not exist.");

    $attributes = $attributes->has('aria-label')
        ? $attributes->merge(['role' => 'img'])
        : $attributes->merge(['aria-hidden' => 'true']);
@endphp

{!! preg_replace('/^<svg\b/', '<svg ' . $attributes, trim(file_get_contents($path)), 1) !!}
