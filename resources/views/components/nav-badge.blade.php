@props([
    'item',
    'context' => 'sidebar',
])

@php
    /** @var \Coolsam\FilamentChrome\Menu\MenuItem $item */
@endphp

{{--
  NavigationItem badge parity (badge / badgeColor / badgeTooltip).

  Unlike stock Filament (which Alpine-hides badges when the desktop rail is
  collapsed), chrome keeps badges visible: CSS pins a compact indicator on the
  icon tile. Do not reintroduce x-show="$store.sidebar.isOpen" here.
--}}
@if ($item->hasBadge())
    <span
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
