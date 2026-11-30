@props([
    'item',
    'itemClass' => '',
    'itemActiveClass' => '',
    'groupActiveClass' => '',
    'useAccordion' => true,
])

@php
    /** @var \Coolsam\FilamentChrome\Menu\MenuItem $item */

    $isRtl = __('filament-panels::layout.direction') === 'rtl';
    $isActive = $item->isActiveBranch();
@endphp

{{--
  Desktop collapsed rail: Filament-parity group flyout.
  Teleport so Soft Floating / overflow:hidden sidebars cannot clip the panel.
--}}
<x-filament::dropdown
    :placement="$isRtl ? 'left-start' : 'right-start'"
    teleport
    x-show="! $store.sidebar.isOpen"
    {{ $attributes->class(['fi-chrome-nav-collapsed-flyout']) }}
>
    <x-slot name="trigger">
        <button
            type="button"
            aria-label="{{ $item->label }}"
            x-data="filamentSidebarTooltip"
            x-tooltip="getTooltip({ content: @js($item->label), allowHTML: false })"
            @class([
                'fi-chrome-nav-item fi-chrome-nav-collapsed-trigger',
                $itemClass,
                'fi-chrome-nav-active' => $isActive,
                $groupActiveClass => $isActive,
            ])
        >
            <x-filament-chrome::nav-icon :icon="$item->icon" />
        </button>
    </x-slot>

    {{--
      Always accordion inside the flyout so nested groups get icon + label + chevron
      rows (Static sidebar trees stay Static when expanded; only the popover nests).
    --}}
    <div
        @class([
            'fi-chrome-sidebar-collapsed-panel',
        ])
        data-fi-chrome-nav-accordion
    >
        <div class="fi-chrome-sidebar-collapsed-panel__header">
            {{ $item->label }}
        </div>

        <x-filament-chrome::nav-tree-items
            :items="$item->children"
            :item-class="$itemClass"
            :item-active-class="$itemActiveClass"
            :group-active-class="$groupActiveClass"
            :use-accordion="true"
            :show-icons="true"
            :collapsed-rail="false"
        />
    </div>
</x-filament::dropdown>
