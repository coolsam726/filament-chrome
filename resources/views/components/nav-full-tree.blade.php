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
    $variantClass = match ($variant) {
        'mobile' => 'fi-chrome-sidebar-nav--mobile',
        'top-mobile' => 'fi-chrome-sidebar-nav--top-mobile',
        'side' => 'fi-chrome-sidebar-nav--side',
        default => 'fi-chrome-sidebar-nav--' . $variant,
    };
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
    @foreach ($items as $root)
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
