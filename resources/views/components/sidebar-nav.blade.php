@props([
    'layout' => null,
    'theme' => null,
])

@php
    /** @var \Coolsam\FilamentChrome\Menu\MenuLayout|null $layout */
    /** @var \Coolsam\FilamentChrome\Themes\ChromeTheme|null $theme */

    use Coolsam\FilamentChrome\Enums\NavigationType;
    use Coolsam\FilamentChrome\Enums\SideNavMode;
    use Coolsam\FilamentChrome\FilamentChrome;

    $plugin = FilamentChrome::tryCurrent();
    $theme ??= $plugin?->getTheme();
    $navClass = $theme?->navigation() ?? '';
    $itemClass = $theme?->navigationItem() ?? '';
    $itemActiveClass = $theme?->navigationItemActive() ?? '';
    $groupActiveClass = $theme?->navigationGroupActive() ?? '';

    $type = $layout?->navigationType ?? $plugin?->getNavigationType() ?? NavigationType::App;
    $sideNavMode = $layout?->sideNavMode ?? $plugin?->getSideNavMode() ?? SideNavMode::Accordion;
    $roots = $layout?->menuRoots ?? [];
    $secondary = $layout?->menuSecondary ?? [];
    // Accordion: SIDE + APP_INVERSE when SideNavMode::Accordion; TOP mobile drawer always accordion.
    $useAccordion = ($type->usesSideNavModeOnDesktop() && $sideNavMode === SideNavMode::Accordion)
        || $type === NavigationType::Top;
@endphp

@if ($type === NavigationType::App)
    {{-- APP: L1 application roots only; L2 lives in the top bar. --}}
    <nav
        {{ $attributes->class(['fi-chrome-sidebar-nav fi-chrome-sidebar-nav--app', $navClass]) }}
        aria-label="{{ __('Applications') }}"
        data-fi-chrome-nav-slot="sidebar-roots"
    >
        @foreach ($roots as $root)
            <a
                href="{{ $root->url ?: '#' }}"
                @class([
                    'fi-chrome-nav-item',
                    $itemClass,
                    'fi-chrome-nav-active' => $root->isActive,
                    $itemActiveClass => $root->isActive,
                ])
            >
                <x-filament-chrome::nav-icon :icon="$root->icon" />
                <span class="fi-chrome-nav-label truncate">{{ $root->label }}</span>
            </a>
        @endforeach
    </nav>
@elseif ($type === NavigationType::AppInverse)
    {{-- APP_INVERSE: secondary L2/L3 — accordion when SideNavMode::Accordion, else flat/static. --}}
    <nav
        {{ $attributes->class(['fi-chrome-sidebar-nav fi-chrome-sidebar-nav--inverse', $navClass]) }}
        aria-label="{{ $layout?->menuActiveRoot?->label ? __(':label menu', ['label' => $layout->menuActiveRoot->label]) : __('Navigation') }}"
        data-fi-chrome-nav-slot="sidebar-secondary"
        @if ($useAccordion) data-fi-chrome-nav-accordion @endif
    >
        <x-filament-chrome::nav-tree-items
            :items="$secondary"
            :item-class="$itemClass"
            :item-active-class="$itemActiveClass"
            :group-active-class="$groupActiveClass"
            :use-accordion="$useAccordion"
            :show-icons="true"
        />
    </nav>
@elseif ($type === NavigationType::Side || $type === NavigationType::Top)
    {{-- SIDE: full desktop tree. TOP: same full tree for the mobile drawer (desktop column is offcanvas-hidden). --}}
    <nav
        {{ $attributes->class([
            'fi-chrome-sidebar-nav',
            'fi-chrome-sidebar-nav--side' => $type === NavigationType::Side,
            'fi-chrome-sidebar-nav--top-mobile' => $type === NavigationType::Top,
            $navClass,
        ]) }}
        aria-label="{{ __('Navigation') }}"
        data-fi-chrome-nav-slot="sidebar-roots"
        @if ($useAccordion) data-fi-chrome-nav-accordion @endif
    >
        @foreach ($roots as $root)
            @if ($root->hasChildren())
                @if ($useAccordion)
                    <details @class(['fi-chrome-nav-group-collapsible', 'fi-chrome-nav-group-active' => $root->isActive]) {{ $root->isActive ? 'open' : '' }}>
                        <summary @class([
                            'fi-chrome-nav-item',
                            $itemClass,
                            'fi-chrome-nav-active' => $root->isActive,
                            $groupActiveClass => $root->isActive,
                        ])>
                            <x-filament-chrome::nav-icon :icon="$root->icon" />
                            <span class="fi-chrome-nav-label truncate flex-1">{{ $root->label }}</span>
                            <x-filament::icon
                                icon="heroicon-o-chevron-down"
                                class="fi-chrome-nav-chevron"
                            />
                        </summary>
                        <div @class(['fi-chrome-nav-tree', 'fi-chrome-nav-tree--active' => $root->isActive])>
                            <x-filament-chrome::nav-tree-items
                                :items="$root->children"
                                :item-class="$itemClass"
                                :item-active-class="$itemActiveClass"
                                :group-active-class="$groupActiveClass"
                                :use-accordion="true"
                                :show-icons="false"
                            />
                        </div>
                    </details>
                @else
                    <div class="fi-chrome-nav-group">
                        <p class="fi-chrome-nav-group-label">
                            <x-filament-chrome::nav-icon :icon="$root->icon" size="sm" />
                            {{ $root->label }}
                        </p>
                        <div @class(['fi-chrome-nav-tree', 'fi-chrome-nav-tree--active' => $root->isActive])>
                            <x-filament-chrome::nav-tree-items
                                :items="$root->children"
                                :item-class="$itemClass"
                                :item-active-class="$itemActiveClass"
                                :group-active-class="$groupActiveClass"
                                :use-accordion="false"
                                :show-icons="false"
                            />
                        </div>
                    </div>
                @endif
            @else
                <a
                    href="{{ $root->url ?: '#' }}"
                    @class([
                        'fi-chrome-nav-item',
                        $itemClass,
                        'fi-chrome-nav-active' => $root->isActive,
                        $itemActiveClass => $root->isActive,
                    ])
                >
                    <x-filament-chrome::nav-icon :icon="$root->icon" />
                    <span class="fi-chrome-nav-label truncate">{{ $root->label }}</span>
                </a>
            @endif
        @endforeach
    </nav>
@endif
{{-- TOP: desktop sidebar is empty (offcanvas); mobile drawer handled by host app. --}}
