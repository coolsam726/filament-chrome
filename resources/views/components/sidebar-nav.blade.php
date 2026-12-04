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
    $menuTree = $layout?->menuTree ?: $roots;
    // SIDE (+ APP/APP_INVERSE mobile) honor SideNavMode. TOP always accordion —
    // SideNavMode must not affect TOP subnav (topbar dropdown or mobile tree).
    $useTreeAccordion = $type === NavigationType::Top
        || $sideNavMode === SideNavMode::Accordion;
    // APP_INVERSE desktop secondary also honors SideNavMode.
    $useInverseAccordion = $type->usesSideNavModeOnDesktop() && $sideNavMode === SideNavMode::Accordion;
    // APP / APP_INVERSE need a separate mobile full tree; SIDE / TOP already are full trees.
    $needsMobileFullTree = in_array($type, [NavigationType::App, NavigationType::AppInverse], true);
    $sidebarCollapsible = filament()->isSidebarCollapsibleOnDesktop();
@endphp

@if ($type === NavigationType::App)
    {{-- APP desktop: L1 application roots only; L2 lives in the top bar. --}}
    <nav
        {{ $attributes->class([
            'fi-chrome-sidebar-nav fi-chrome-sidebar-nav--app fi-chrome-sidebar-nav--desktop',
            $navClass,
        ]) }}
        aria-label="{{ __('filament-chrome::navigation.applications') }}"
        data-fi-chrome-nav-slot="sidebar-roots"
    >
        <ul class="fi-chrome-nav-list">
            @foreach ($roots as $root)
                <li
                    {{ $root->extraAttributeBag()->class([
                        'fi-sidebar-item',
                        'fi-sidebar-item-has-url' => filled($root->url),
                        'fi-active' => $root->isActive,
                    ]) }}
                    @if ($root->isGroup()) data-group-label="{{ $root->groupKey }}" @endif
                >
                    <a
                        {{ $root->hrefHtml() }}
                        @if ($root->isActive) aria-current="page" @endif
                        x-on:click="$store.sidebar.isMobile && $store.sidebar.close()"
                        @if ($sidebarCollapsible)
                            x-bind:aria-label="$store.sidebar.isOpen ? null : @js($root->label)"
                            x-data="filamentSidebarTooltip"
                            x-tooltip="getTooltip({ content: @js($root->label), allowHTML: false })"
                        @endif
                        @class([
                            'fi-chrome-nav-item',
                            'fi-sidebar-item-btn',
                            $itemClass,
                            'fi-chrome-nav-active' => $root->isActive,
                            'fi-active' => $root->isActive,
                            $itemActiveClass => $root->isActive,
                        ])
                    >
                        <x-filament-chrome::nav-icon :icon="$root->icon" />
                        <span
                            @if ($sidebarCollapsible)
                                x-show="$store.sidebar.isOpen"
                                x-transition:enter="fi-transition-enter"
                                x-transition:enter-start="fi-transition-enter-start"
                                x-transition:enter-end="fi-transition-enter-end"
                            @endif
                            class="fi-chrome-nav-label fi-sidebar-item-label truncate"
                        >{{ $root->displayLabel() }}</span>
                        <x-filament-chrome::nav-badge :item="$root" />
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
@elseif ($type === NavigationType::AppInverse)
    {{-- APP_INVERSE desktop: secondary L2/L3 — accordion when SideNavMode::Accordion. --}}
    <nav
        {{ $attributes->class([
            'fi-chrome-sidebar-nav fi-chrome-sidebar-nav--inverse fi-chrome-sidebar-nav--desktop',
            $navClass,
        ]) }}
        aria-label="{{ $layout?->menuActiveRoot?->label ? __('filament-chrome::navigation.menu', ['label' => $layout->menuActiveRoot->label]) : __('filament-chrome::navigation.label') }}"
        data-fi-chrome-nav-slot="sidebar-secondary"
        @if ($useInverseAccordion) data-fi-chrome-nav-accordion @endif
    >
        <ul class="fi-chrome-nav-list">
            <x-filament-chrome::nav-tree-items
                :items="$secondary"
                :item-class="$itemClass"
                :item-active-class="$itemActiveClass"
                :group-active-class="$groupActiveClass"
                :use-accordion="$useInverseAccordion"
                :show-icons="true"
                :collapsed-rail="$sidebarCollapsible"
            />
        </ul>
    </nav>
@elseif ($type === NavigationType::Side || $type === NavigationType::Top)
    {{-- SIDE / TOP: full tree (TOP desktop column is offcanvas-hidden; mobile drawer still uses this). --}}
    <x-filament-chrome::nav-full-tree
        :items="$roots"
        :item-class="$itemClass"
        :item-active-class="$itemActiveClass"
        :group-active-class="$groupActiveClass"
        :use-accordion="$useTreeAccordion"
        :nav-class="$navClass"
        :variant="$type === NavigationType::Top ? 'top-mobile' : 'side'"
        {{ $attributes }}
    />
@endif

@if ($needsMobileFullTree)
    {{-- Mobile: every mode gets the full tree in the drawer, honoring SideNavMode. --}}
    <x-filament-chrome::nav-full-tree
        :items="$menuTree"
        :item-class="$itemClass"
        :item-active-class="$itemActiveClass"
        :group-active-class="$groupActiveClass"
        :use-accordion="$useTreeAccordion"
        :nav-class="$navClass"
        variant="mobile"
        class="fi-sidebar-nav-groups fi-chrome-sidebar-nav--mobile-only"
    />
@endif
