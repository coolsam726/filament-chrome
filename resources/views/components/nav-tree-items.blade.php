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
                    'fi-chrome-nav-group-active' => $item->isActiveBranch(),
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
                    $itemClass,
                    'fi-chrome-nav-active' => $item->isActiveBranch(),
                    $groupActiveClass => $item->isActiveBranch(),
                ])>
                    @if ($showIcons && $item->icon)
                        <x-filament-chrome::nav-icon :icon="$item->icon" :fallback="false" />
                    @endif
                    <span class="fi-chrome-nav-label truncate flex-1">{{ $item->label }}</span>
                    <x-filament::icon
                        icon="heroicon-o-chevron-down"
                        class="fi-chrome-nav-chevron"
                    />
                </summary>
                <div @class(['fi-chrome-nav-tree', 'fi-chrome-nav-tree--active' => $item->isActiveBranch()])>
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
                    <p class="fi-chrome-nav-subgroup-label">{{ $item->label }}</p>
                    @foreach ($item->children as $child)
                        @if ($child->hasChildren())
                            <p class="fi-chrome-nav-subgroup-label">{{ $child->label }}</p>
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
                                href="{{ $child->url ?: '#' }}"
                                @class([
                                    'fi-chrome-nav-item',
                                    $itemClass,
                                    'fi-chrome-nav-active' => $child->isActive,
                                    $itemActiveClass => $child->isActive,
                                ])
                            >
                                <span class="fi-chrome-nav-label truncate">{{ $child->label }}</span>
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
                <p class="fi-chrome-nav-subgroup-label">{{ $item->label }}</p>
                @foreach ($item->children as $child)
                    @if ($child->hasChildren())
                        <p class="fi-chrome-nav-subgroup-label">{{ $child->label }}</p>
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
                            href="{{ $child->url ?: '#' }}"
                            @class([
                                'fi-chrome-nav-item',
                                $itemClass,
                                'fi-chrome-nav-active' => $child->isActive,
                                $itemActiveClass => $child->isActive,
                            ])
                        >
                            <span class="fi-chrome-nav-label truncate">{{ $child->label }}</span>
                        </a>
                    @endif
                @endforeach
            @endif
        @endif
    @else
        <a
            href="{{ $item->url ?: '#' }}"
            @if ($sidebarCollapsible)
                x-bind:aria-label="$store.sidebar.isOpen ? null : @js($item->label)"
                x-data="filamentSidebarTooltip"
                x-tooltip="getTooltip({ content: @js($item->label), allowHTML: false })"
            @endif
            @class([
                'fi-chrome-nav-item',
                $itemClass,
                'fi-chrome-nav-active' => $item->isActive,
                $itemActiveClass => $item->isActive,
            ])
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
                class="fi-chrome-nav-label truncate"
            >{{ $item->label }}</span>
        </a>
    @endif
@endforeach
