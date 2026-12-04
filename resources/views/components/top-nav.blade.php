@props([
    'items' => [],
    'theme' => null,
    'layout' => null,
])

@php
    use Coolsam\FilamentChrome\Enums\NavigationType;
    use Coolsam\FilamentChrome\FilamentChrome;

    // Empty APP secondary (leaf L1) must not emit a blank top-nav strip / Soft Floating pill.
    if ($items === []) {
        return;
    }

    $plugin = FilamentChrome::tryCurrent();
    $theme ??= $plugin?->getTheme();
    $type = $layout?->navigationType ?? $plugin?->getNavigationType() ?? NavigationType::App;
    $itemClass = $theme?->navigationItem() ?? '';
    $itemActiveClass = $theme?->navigationItemActive() ?? '';
    $groupActiveClass = $theme?->navigationGroupActive() ?? '';
    $navClass = $theme?->navigation() ?? '';
    $topbarClass = $theme?->topbar() ?? '';
    // APP secondary links are text-only (Shamar parity). L1 roots (inverse/top) keep icons.
    $showIcons = $type !== NavigationType::App;
@endphp

<div
    {{ $attributes->class([
        'fi-chrome-top-nav',
        'fi-chrome-top-nav--' . $type->value,
        $navClass,
        $topbarClass,
    ]) }}
    data-fi-chrome-top-nav="{{ $type->value }}"
    data-fi-chrome-more-active-class="{{ $itemActiveClass }}"
>
    <ul class="fi-chrome-top-nav__items">
        @foreach ($items as $item)
            @if ($item->hasChildren())
                {{-- Active/theme classes only on the trigger chip — not the wrapper —
                     so Shamar asymmetric radius is not boxed by a square shaded parent. --}}
                <li
                    {{ ($item->isGroup() ? $item->extraAttributeBag('topbar') : new \Illuminate\View\ComponentAttributeBag)->class([
                        'fi-chrome-top-nav__item fi-chrome-top-nav__dropdown',
                        'fi-topbar-item',
                        'fi-active' => $item->isActive,
                    ]) }}
                    @if ($item->isGroup()) data-group-label="{{ $item->groupKey }}" @endif
                >
                    {{-- Accordion source for More overflow (Filament dropdown teleports; cloneNode is empty).
                         Same nested <details> tree as TOP dropdown panels — SideNavMode must not force static groups. --}}
                    <template data-fi-chrome-more-source>
                        <div
                            class="fi-chrome-top-nav__more-item fi-chrome-top-nav__more-group"
                            data-fi-chrome-top-subnav="accordion"
                        >
                            <details @class([
                                'fi-chrome-nav-group-collapsible',
                                'fi-chrome-nav-group-active' => $item->isActiveBranch(),
                            ]) {{ $item->isActiveBranch() ? 'open' : '' }}>
                                <summary @class([
                                    'fi-chrome-nav-item',
                                    $itemClass,
                                    'fi-chrome-nav-active' => $item->isActiveBranch(),
                                    $groupActiveClass => $item->isActiveBranch(),
                                ])>
                                    @if ($showIcons)
                                        <x-filament-chrome::nav-icon :icon="$item->icon" />
                                    @endif
                                    <span class="fi-chrome-nav-label truncate flex-1">{{ $item->displayLabel() }}</span>
                                    <x-filament::icon
                                        icon="heroicon-o-chevron-down"
                                        class="fi-chrome-nav-chevron"
                                    />
                                </summary>
                                <ul @class(['fi-chrome-nav-tree', 'fi-chrome-nav-tree--active' => $item->isActiveBranch()])>
                                    <x-filament-chrome::nav-tree-items
                                        :items="$item->children"
                                        :item-class="$itemClass"
                                        :item-active-class="$itemActiveClass"
                                        :group-active-class="$groupActiveClass"
                                        :use-accordion="true"
                                        :show-icons="false"
                                    />
                                </ul>
                            </details>
                        </div>
                    </template>

                    <x-filament::dropdown placement="bottom-start" teleport>
                        <x-slot name="trigger">
                            <button
                                type="button"
                                @class([
                                    'fi-chrome-nav-item fi-chrome-top-nav__trigger',
                                    'fi-topbar-item-btn',
                                    $itemClass,
                                    'fi-chrome-nav-active' => $item->isActive,
                                    'is-active' => $item->isActive,
                                    $itemActiveClass => $item->isActive,
                                ])
                            >
                                @if ($showIcons)
                                    <x-filament-chrome::nav-icon :icon="$item->icon" />
                                @endif
                                <span class="fi-topbar-item-label truncate">{{ $item->displayLabel() }}</span>
                                <x-filament::icon
                                    icon="heroicon-o-chevron-down"
                                    class="fi-chrome-nav-chevron fi-topbar-group-toggle-icon h-3 w-3 shrink-0 opacity-60"
                                />
                            </button>
                        </x-slot>

                        {{-- TOP subnav is always nested accordion — SideNavMode must not apply here. --}}
                        <div
                            class="fi-chrome-top-nav__dropdown-panel"
                            data-fi-chrome-nav-accordion
                            data-fi-chrome-top-subnav="accordion"
                        >
                            <ul class="fi-chrome-nav-list">
                                <x-filament-chrome::nav-tree-items
                                    :items="$item->children"
                                    :item-class="$itemClass"
                                    :item-active-class="$itemActiveClass"
                                    :group-active-class="$groupActiveClass"
                                    :use-accordion="true"
                                    :show-icons="$showIcons"
                                />
                            </ul>
                        </div>
                    </x-filament::dropdown>
                </li>
            @else
                <li
                    {{ $item->extraAttributeBag('topbar')->class([
                        'fi-chrome-top-nav__item',
                        'fi-topbar-item',
                        'fi-active' => $item->isActive,
                    ]) }}
                >
                    <a
                        {{ $item->hrefHtml() }}
                        @if ($item->isActive) aria-current="page" @endif
                        @class([
                            'fi-chrome-nav-item',
                            'fi-topbar-item-btn',
                            $itemClass,
                            'fi-chrome-nav-active' => $item->isActive,
                            'is-active' => $item->isActive,
                            'fi-active' => $item->isActive,
                            $itemActiveClass => $item->isActive,
                        ])
                    >
                        <template data-fi-chrome-more-source>
                            <a
                                {{ $item->hrefHtml() }}
                                @if ($item->isActive) aria-current="page" @endif
                                @class([
                                    'fi-chrome-top-nav__more-item fi-chrome-nav-item',
                                    'fi-chrome-nav-active' => $item->isActive,
                                ])
                            >
                                <span class="truncate">{{ $item->displayLabel() }}</span>
                                <x-filament-chrome::nav-badge :item="$item" context="topbar" />
                            </a>
                        </template>
                        @if ($showIcons)
                            <x-filament-chrome::nav-icon :icon="$item->icon" />
                        @endif
                        <span class="fi-topbar-item-label truncate">{{ $item->displayLabel() }}</span>
                        <x-filament-chrome::nav-badge :item="$item" context="topbar" />
                    </a>
                </li>
            @endif
        @endforeach
    </ul>

    <div class="fi-chrome-top-nav__more" hidden>
        <button
            type="button"
            @class([
                'fi-chrome-nav-item',
                $itemClass,
            ])
            data-fi-chrome-more-trigger
            data-fi-chrome-more-active-class="{{ $itemActiveClass }}"
            aria-haspopup="true"
            aria-expanded="false"
            aria-current="false"
        >
            {{ __('filament-chrome::navigation.more') }}
            <x-filament::icon
                icon="heroicon-o-chevron-down"
                class="fi-chrome-nav-chevron h-3 w-3 shrink-0 opacity-60"
            />
        </button>
        <div
            class="fi-chrome-top-nav__more-menu"
            data-fi-chrome-more-menu
            data-fi-chrome-nav-accordion
            data-fi-chrome-top-subnav="accordion"
            hidden
            role="menu"
        ></div>
    </div>
</div>
