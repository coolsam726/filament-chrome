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
    $placement = $isRtl ? 'left-start' : 'right-start';
@endphp

{{--
  Desktop collapsed rail: Filament-parity group flyout.

  Filament's dropdown `teleport` prop only sets Floating UI `strategy: fixed` —
  the panel stays under `.fi-sidebar`. Soft Floating's float card uses
  `overflow: hidden` (+ transform/sticky stacking), which clips the panel to a
  triangle + sliver. Dark-sidebar themes also leak rail ink into the white
  popover via inheritance.

  Alpine `x-teleport="body"` moves the panel to <body> so it paints above the
  rail and uses workspace surface/text tokens (see chrome.css).
--}}
<div
    x-data="filamentDropdown({ isMenu: true })"
    x-show="! $store.sidebar.isOpen"
    x-cloak
    x-effect="if ($store.sidebar.isOpen) { $refs.panel?.close?.() }"
    {{ $attributes->class(['fi-dropdown', 'fi-chrome-nav-collapsed-flyout']) }}
>
    <div
        x-on:mousedown="$event.button === 0 && toggle($event)"
        class="fi-dropdown-trigger"
    >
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
    </div>

    <template x-teleport="body">
        {{--
          Always accordion inside the flyout so nested groups get icon + label + chevron
          rows (Static sidebar trees stay Static when expanded; only the popover nests).
        --}}
        <div
            x-cloak
            x-float.placement.{{ $placement }}.flip.teleport.offset="{ offset: 8 }"
            x-ref="panel"
            x-transition:enter-start="fi-opacity-0"
            x-transition:leave-end="fi-opacity-0"
            role="menu"
            @class([
                'fi-dropdown-panel',
                'fi-chrome-nav-collapsed-flyout-panel',
            ])
        >
            <div
                class="fi-chrome-sidebar-collapsed-panel"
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
        </div>
    </template>
</div>
