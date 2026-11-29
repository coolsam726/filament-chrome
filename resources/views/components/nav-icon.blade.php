@props([
    'icon' => null,
    'size' => 'md',
    'fallback' => true,
])

@php
    use Filament\Support\Enums\IconSize;

    $resolved = $icon;

    if ($resolved === null && $fallback) {
        $resolved = 'heroicon-o-squares-2x2';
    }

    $iconSize = match ($size) {
        'sm' => IconSize::Small,
        default => IconSize::Medium,
    };

    $wrapClass = match ($size) {
        'sm' => 'fi-chrome-nav-icon-wrap fi-chrome-nav-icon-wrap--sm',
        default => 'fi-chrome-nav-icon-wrap',
    };
@endphp

@if ($resolved !== null)
    <span {{ $attributes->class([$wrapClass]) }}>
        <x-filament::icon
            :icon="$resolved"
            :size="$iconSize"
            class="fi-chrome-nav-icon"
        />
    </span>
@endif
