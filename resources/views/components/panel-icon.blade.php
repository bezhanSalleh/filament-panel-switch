@props([
    'icon',
    'darkIcon' => null,
    'renderAsImage' => false,
    'alt' => '',
])

@php
    $darkIcon ??= $icon;
@endphp

@if ($darkIcon === $icon)
    @if ($renderAsImage)
        <img src="{{ $icon }}" alt="{{ $alt }}" {{ $attributes }} />
    @else
        <x-filament::icon :icon="$icon" {{ $attributes }} />
    @endif
@else
    <span x-data="{ get isDark() { return $store.theme === 'dark' || ($store.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches) } }" class="contents">
        @if ($renderAsImage)
            <img src="{{ $icon }}" alt="{{ $alt }}" x-show="!isDark" {{ $attributes }} />
            <img src="{{ $darkIcon }}" alt="{{ $alt }}" x-show="isDark" x-cloak {{ $attributes }} />
        @else
            <x-filament::icon :icon="$icon" x-show="!isDark" {{ $attributes }} />
            <x-filament::icon :icon="$darkIcon" x-show="isDark" x-cloak {{ $attributes }} />
        @endif
    </span>
@endif
