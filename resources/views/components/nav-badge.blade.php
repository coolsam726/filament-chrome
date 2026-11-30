@props([
    'item',
    'context' => 'sidebar',
    'collapsedRail' => false,
])

@php
    /** @var \Coolsam\FilamentChrome\Menu\MenuItem $item */
@endphp

{{-- Filament NavigationItem badge parity (badge / badgeColor / badgeTooltip). --}}
@if ($item->hasBadge())
    <span
        @if ($collapsedRail)
            x-show="$store.sidebar.isOpen"
            x-transition:enter="fi-transition-enter"
            x-transition:enter-start="fi-transition-enter-start"
            x-transition:enter-end="fi-transition-enter-end"
        @endif
        @class([
            'fi-chrome-nav-badge',
            'fi-sidebar-item-badge-ctn' => $context === 'sidebar',
        ])
    >
        <x-filament::badge
            :color="$item->badgeColor"
            :size="$context === 'topbar' ? 'sm' : null"
            :tooltip="$item->badgeTooltip"
        >
            {{ $item->badge }}
        </x-filament::badge>
    </span>
@endif
