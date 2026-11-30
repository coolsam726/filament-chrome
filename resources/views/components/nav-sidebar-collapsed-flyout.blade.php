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

  Use Filament's <x-filament::dropdown teleport> (Floating UI strategy: fixed).
  Do NOT Alpine-x-teleport the panel to <body>: @awcodes/alpine-floating-ui
  assumes the panel remains under the dropdown's [x-data] root
  (`parentElement.closest('[x-data]')`). Body teleport nulls that, crashes
  float init (`querySelectorAll` on null), leaves x-cloak on triggers, and
  breaks `$refs.panel` — only leaf icons stay visible and flyouts never open.

  Soft Floating's float card `overflow: hidden` still clips fixed panels; shared
  chrome sets overflow: visible on the collapsed desktop rail (nav stays the
  scroll host). Workspace surface/text tokens on the panel live in chrome.css.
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
            @if ($item->hasBadge())
                <x-filament-chrome::nav-badge :item="$item" />
            @elseif ($item->hasDescendantBadge())
                <span class="fi-chrome-nav-badge fi-chrome-nav-badge--presence" aria-hidden="true"></span>
            @endif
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
            {{ $item->displayLabel() }}
        </div>

        <ul class="fi-chrome-nav-list">
            <x-filament-chrome::nav-tree-items
                :items="$item->children"
                :item-class="$itemClass"
                :item-active-class="$itemActiveClass"
                :group-active-class="$groupActiveClass"
                :use-accordion="true"
                :show-icons="true"
                :collapsed-rail="false"
            />
        </ul>
    </div>
</x-filament::dropdown>
