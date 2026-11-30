@props([
    'items' => [],
    'itemClass' => '',
    'itemActiveClass' => '',
    'groupActiveClass' => '',
    'useAccordion' => false,
    'showIcons' => true,
    'collapsedRail' => false,
])

@php
    $sidebarCollapsible = $collapsedRail && filament()->isSidebarCollapsibleOnDesktop();
@endphp

@foreach ($items as $item)
    @if ($item->hasChildren())
        @if ($useAccordion)
            <details
                @class([
                    'fi-chrome-nav-group-collapsible',
                    'fi-sidebar-item',
                    'fi-chrome-nav-group-active' => $item->isActiveBranch(),
                    'fi-sidebar-item-has-active-child-items' => $item->isActiveBranch(),
                ])
                @if ($sidebarCollapsible)
                    x-show="$store.sidebar.isOpen"
                    x-transition:enter="fi-transition-enter"
                    x-transition:enter-start="fi-transition-enter-start"
                    x-transition:enter-end="fi-transition-enter-end"
                @endif
                {{ $item->isActiveBranch() ? 'open' : '' }}
            >
                <summary @class([
                    'fi-chrome-nav-item',
                    'fi-sidebar-item-btn',
                    $itemClass,
                    'fi-chrome-nav-active' => $item->isActiveBranch(),
                    $groupActiveClass => $item->isActiveBranch(),
                ])>
                    @if ($showIcons && $item->icon)
                        <x-filament-chrome::nav-icon :icon="$item->icon" :fallback="false" />
                    @endif
                    <span class="fi-chrome-nav-label fi-sidebar-item-label truncate flex-1">{{ $item->displayLabel() }}</span>
                    <x-filament::icon
                        icon="heroicon-o-chevron-down"
                        class="fi-chrome-nav-chevron"
                    />
                </summary>
                <div @class(['fi-chrome-nav-tree', 'fi-sidebar-sub-group-items', 'fi-chrome-nav-tree--active' => $item->isActiveBranch()])>
                    <x-filament-chrome::nav-tree-items
                        :items="$item->children"
                        :item-class="$itemClass"
                        :item-active-class="$itemActiveClass"
                        :group-active-class="$groupActiveClass"
                        :use-accordion="$useAccordion"
                        :show-icons="false"
                        :collapsed-rail="false"
                    />
                </div>
            </details>

            @if ($sidebarCollapsible)
                <x-filament-chrome::nav-sidebar-collapsed-flyout
                    :item="$item"
                    :item-class="$itemClass"
                    :item-active-class="$itemActiveClass"
                    :group-active-class="$groupActiveClass"
                    :use-accordion="true"
                />
            @endif
        @else
            @if ($sidebarCollapsible)
                {{-- Static L1 group: expanded tree when open; icon flyout when collapsed. --}}
                <div
                    class="fi-chrome-nav-group"
                    x-show="$store.sidebar.isOpen"
                    x-transition:enter="fi-transition-enter"
                    x-transition:enter-start="fi-transition-enter-start"
                    x-transition:enter-end="fi-transition-enter-end"
                >
                    <p class="fi-chrome-nav-subgroup-label">{{ $item->displayLabel() }}</p>
                    @foreach ($item->children as $child)
                        @if ($child->hasChildren())
                            <p class="fi-chrome-nav-subgroup-label">{{ $child->displayLabel() }}</p>
                            <x-filament-chrome::nav-tree-items
                                :items="$child->children"
                                :item-class="$itemClass"
                                :item-active-class="$itemActiveClass"
                                :group-active-class="$groupActiveClass"
                                :use-accordion="false"
                                :show-icons="false"
                                :collapsed-rail="false"
                            />
                        @else
                            <a
                                {{ $child->hrefHtml() }}
                                @if ($child->isActive) aria-current="page" @endif
                                x-on:click="$store.sidebar.isMobile && $store.sidebar.close()"
                                {{ $child->extraAttributeBag()->class([
                                    'fi-chrome-nav-item',
                                    'fi-sidebar-item fi-sidebar-item-btn',
                                    'fi-sidebar-item-has-url' => filled($child->url),
                                    $itemClass,
                                    'fi-chrome-nav-active' => $child->isActive,
                                    'fi-active' => $child->isActive,
                                    $itemActiveClass => $child->isActive,
                                ]) }}
                            >
                                <span class="fi-chrome-nav-label fi-sidebar-item-label truncate">{{ $child->displayLabel() }}</span>
                                <x-filament-chrome::nav-badge :item="$child" />
                            </a>
                        @endif
                    @endforeach
                </div>

                <x-filament-chrome::nav-sidebar-collapsed-flyout
                    :item="$item"
                    :item-class="$itemClass"
                    :item-active-class="$itemActiveClass"
                    :group-active-class="$groupActiveClass"
                    :use-accordion="false"
                />
            @else
                <p class="fi-chrome-nav-subgroup-label">{{ $item->displayLabel() }}</p>
                @foreach ($item->children as $child)
                    @if ($child->hasChildren())
                        <p class="fi-chrome-nav-subgroup-label">{{ $child->displayLabel() }}</p>
                        <x-filament-chrome::nav-tree-items
                            :items="$child->children"
                            :item-class="$itemClass"
                            :item-active-class="$itemActiveClass"
                            :group-active-class="$groupActiveClass"
                            :use-accordion="false"
                            :show-icons="false"
                            :collapsed-rail="false"
                        />
                    @else
                        <a
                            {{ $child->hrefHtml() }}
                            @if ($child->isActive) aria-current="page" @endif
                            x-on:click="$store.sidebar.isMobile && $store.sidebar.close()"
                            {{ $child->extraAttributeBag()->class([
                                'fi-chrome-nav-item',
                                'fi-sidebar-item fi-sidebar-item-btn',
                                'fi-sidebar-item-has-url' => filled($child->url),
                                $itemClass,
                                'fi-chrome-nav-active' => $child->isActive,
                                'fi-active' => $child->isActive,
                                $itemActiveClass => $child->isActive,
                            ]) }}
                        >
                            <span class="fi-chrome-nav-label fi-sidebar-item-label truncate">{{ $child->displayLabel() }}</span>
                            <x-filament-chrome::nav-badge :item="$child" />
                        </a>
                    @endif
                @endforeach
            @endif
        @endif
    @else
        <a
            {{ $item->hrefHtml() }}
            @if ($item->isActive) aria-current="page" @endif
            x-on:click="$store.sidebar.isMobile && $store.sidebar.close()"
            @if ($sidebarCollapsible)
                x-bind:aria-label="$store.sidebar.isOpen ? null : @js($item->label)"
                x-data="filamentSidebarTooltip"
                x-tooltip="getTooltip({ content: @js($item->label), allowHTML: false })"
            @endif
            {{ $item->extraAttributeBag()->class([
                'fi-chrome-nav-item',
                'fi-sidebar-item fi-sidebar-item-btn',
                'fi-sidebar-item-has-url' => filled($item->url),
                $itemClass,
                'fi-chrome-nav-active' => $item->isActive,
                'fi-active' => $item->isActive,
                $itemActiveClass => $item->isActive,
            ]) }}
        >
            @if ($showIcons && $item->icon)
                <x-filament-chrome::nav-icon :icon="$item->icon" :fallback="false" />
            @endif
            <span
                @if ($sidebarCollapsible)
                    x-show="$store.sidebar.isOpen"
                    x-transition:enter="fi-transition-enter"
                    x-transition:enter-start="fi-transition-enter-start"
                    x-transition:enter-end="fi-transition-enter-end"
                @endif
                class="fi-chrome-nav-label fi-sidebar-item-label truncate"
            >{{ $item->displayLabel() }}</span>
            <x-filament-chrome::nav-badge :item="$item" :collapsed-rail="$sidebarCollapsible" />
        </a>
    @endif
@endforeach
