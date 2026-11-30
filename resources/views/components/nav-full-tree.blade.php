@props([
    'items' => [],
    'itemClass' => '',
    'itemActiveClass' => '',
    'groupActiveClass' => '',
    'useAccordion' => false,
    'navClass' => '',
    'variant' => 'side',
])

@php
    use Illuminate\Support\Str;
    use Illuminate\View\ComponentAttributeBag;

    $variantClass = match ($variant) {
        'mobile' => 'fi-chrome-sidebar-nav--mobile',
        'top-mobile' => 'fi-chrome-sidebar-nav--top-mobile',
        'side' => 'fi-chrome-sidebar-nav--side',
        default => 'fi-chrome-sidebar-nav--' . $variant,
    };

    // Collapsed icon rail is a desktop SIDE/APP concern. Mobile drawer trees stay full-width.
    $sidebarCollapsible = filament()->isSidebarCollapsibleOnDesktop()
        && ! in_array($variant, ['mobile', 'top-mobile'], true);
@endphp

<nav
    {{ $attributes->class([
        'fi-chrome-sidebar-nav',
        $variantClass,
        $navClass,
    ]) }}
    aria-label="{{ __('Navigation') }}"
    data-fi-chrome-nav-slot="sidebar-tree"
    @if ($useAccordion) data-fi-chrome-nav-accordion @endif
>
    <ul class="fi-chrome-nav-list">
        @foreach ($items as $root)
            @php
                /** @var \Coolsam\FilamentChrome\Menu\MenuItem $root */
                $isGroup = $root->isGroup();
                // Filament `collapsible(false)` groups stay expanded even in accordion mode.
                $asAccordion = $useAccordion && ! ($isGroup && ! $root->isCollapsible);
                // Static groups toggle through Filament's persisted collapsed-groups store.
                $storeCollapsible = (! $asAccordion) && $root->isStoreCollapsible();
                $groupAttributes = $isGroup ? $root->extraAttributeBag() : new ComponentAttributeBag;
                $groupItemsId = $storeCollapsible
                    ? 'fi-chrome-group-items-' . $variant . '-' . Str::slug($root->groupKey) . '-' . substr(md5($root->groupKey), 0, 8)
                    : null;
            @endphp

            @if ($root->hasChildren())
                @if ($asAccordion)
                    <li>
                        <details
                            {{ $groupAttributes->class([
                                'fi-chrome-nav-group-collapsible',
                                'fi-sidebar-group' => $isGroup,
                                'fi-sidebar-item' => ! $isGroup,
                                'fi-collapsible' => $isGroup,
                                'fi-active' => $isGroup && $root->isActive,
                                'fi-sidebar-item-has-active-child-items' => (! $isGroup) && $root->isActive,
                                'fi-chrome-nav-group-active' => $root->isActive,
                            ]) }}
                            @if ($isGroup) data-group-label="{{ $root->groupKey }}" @endif
                            @if ($sidebarCollapsible)
                                x-show="$store.sidebar.isOpen"
                                x-transition:enter="fi-transition-enter"
                                x-transition:enter-start="fi-transition-enter-start"
                                x-transition:enter-end="fi-transition-enter-end"
                            @endif
                            {{ $root->isActive ? 'open' : '' }}
                        >
                            <summary @class([
                                'fi-chrome-nav-item',
                                'fi-sidebar-group-btn' => $isGroup,
                                'fi-sidebar-item-btn' => ! $isGroup,
                                $itemClass,
                                'fi-chrome-nav-active' => $root->isActive,
                                $groupActiveClass => $root->isActive,
                            ])>
                                <x-filament-chrome::nav-icon :icon="$root->icon" />
                                <span @class([
                                    'fi-chrome-nav-label truncate flex-1',
                                    'fi-sidebar-group-label' => $isGroup,
                                    'fi-sidebar-item-label' => ! $isGroup,
                                ])>{{ $root->displayLabel() }}</span>
                                <x-filament::icon
                                    icon="heroicon-o-chevron-down"
                                    class="fi-chrome-nav-chevron"
                                />
                            </summary>
                            <ul @class([
                                'fi-chrome-nav-tree',
                                'fi-sidebar-group-items' => $isGroup,
                                'fi-sidebar-sub-group-items' => ! $isGroup,
                                'fi-chrome-nav-tree--active' => $root->isActive,
                            ])>
                                <x-filament-chrome::nav-tree-items
                                    :items="$root->children"
                                    :item-class="$itemClass"
                                    :item-active-class="$itemActiveClass"
                                    :group-active-class="$groupActiveClass"
                                    :use-accordion="true"
                                    :show-icons="false"
                                    :collapsed-rail="false"
                                />
                            </ul>
                        </details>

                        @if ($sidebarCollapsible)
                            <x-filament-chrome::nav-sidebar-collapsed-flyout
                                :item="$root"
                                :item-class="$itemClass"
                                :item-active-class="$itemActiveClass"
                                :group-active-class="$groupActiveClass"
                                :use-accordion="true"
                            />
                        @endif
                    </li>
                @else
                    {{-- Keep group + collapsed flyout as siblings under one <li> so rail CSS can hide
                         `.fi-chrome-nav-group` without also hiding the flyout trigger. --}}
                    <li>
                        <div
                            {{ $groupAttributes->class([
                                'fi-chrome-nav-group',
                                'fi-sidebar-group' => $isGroup,
                                'fi-sidebar-item' => ! $isGroup,
                                'fi-collapsible' => $storeCollapsible,
                                'fi-active' => $isGroup && $root->isActive,
                                'fi-sidebar-item-has-active-child-items' => (! $isGroup) && $root->isActive,
                            ]) }}
                            @if ($isGroup) data-group-label="{{ $root->groupKey }}" @endif
                            @if ($storeCollapsible)
                                data-fi-chrome-collapsible-group
                                x-data="{ label: @js($root->groupKey) }"
                                x-bind:class="{ 'fi-collapsed': $store.sidebar.groupIsCollapsed(label) }"
                            @endif
                            @if ($sidebarCollapsible)
                                x-show="$store.sidebar.isOpen"
                                x-transition:enter="fi-transition-enter"
                                x-transition:enter-start="fi-transition-enter-start"
                                x-transition:enter-end="fi-transition-enter-end"
                            @endif
                        >
                            <p
                                @class([
                                    'fi-chrome-nav-group-label',
                                    'fi-sidebar-group-btn' => $isGroup,
                                ])
                                @if ($storeCollapsible)
                                    x-on:click="$store.sidebar.toggleCollapsedGroup(label)"
                                @endif
                            >
                                <x-filament-chrome::nav-icon :icon="$root->icon" size="sm" />
                                <span @class([
                                    'fi-chrome-nav-group-label__text',
                                    'fi-sidebar-group-label' => $isGroup,
                                ])>{{ $root->displayLabel() }}</span>
                                @if ($storeCollapsible)
                                    <button
                                        type="button"
                                        class="fi-chrome-nav-group-collapse-btn fi-sidebar-group-collapse-btn"
                                        aria-label="{{ $root->label }}"
                                        aria-controls="{{ $groupItemsId }}"
                                        x-bind:aria-expanded="! $store.sidebar.groupIsCollapsed(label)"
                                        x-on:click.stop="$store.sidebar.toggleCollapsedGroup(label)"
                                    >
                                        <x-filament::icon
                                            icon="heroicon-o-chevron-up"
                                            class="fi-chrome-nav-chevron"
                                        />
                                    </button>
                                @endif
                            </p>
                            <ul
                                @class([
                                    'fi-chrome-nav-tree',
                                    'fi-sidebar-group-items' => $isGroup,
                                    'fi-sidebar-sub-group-items' => ! $isGroup,
                                    'fi-chrome-nav-tree--active' => $root->isActive,
                                ])
                                @if ($storeCollapsible)
                                    id="{{ $groupItemsId }}"
                                    data-fi-chrome-group-items
                                    x-show="! $store.sidebar.groupIsCollapsed(label)"
                                @endif
                            >
                                <x-filament-chrome::nav-tree-items
                                    :items="$root->children"
                                    :item-class="$itemClass"
                                    :item-active-class="$itemActiveClass"
                                    :group-active-class="$groupActiveClass"
                                    :use-accordion="false"
                                    :show-icons="false"
                                    :collapsed-rail="false"
                                />
                            </ul>
                        </div>

                        @if ($sidebarCollapsible)
                            <x-filament-chrome::nav-sidebar-collapsed-flyout
                                :item="$root"
                                :item-class="$itemClass"
                                :item-active-class="$itemActiveClass"
                                :group-active-class="$groupActiveClass"
                                :use-accordion="false"
                            />
                        @endif
                    </li>
                @endif
            @else
                <li
                    {{ $root->extraAttributeBag()->class([
                        'fi-sidebar-item',
                        'fi-sidebar-item-has-url' => filled($root->url),
                        'fi-active' => $root->isActive,
                    ]) }}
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
                        <x-filament-chrome::nav-badge :item="$root" :collapsed-rail="$sidebarCollapsible" />
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</nav>
