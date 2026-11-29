@props([
    'items' => [],
    'itemClass' => '',
    'itemActiveClass' => '',
    'groupActiveClass' => '',
    'useAccordion' => false,
    'showIcons' => true,
])

@foreach ($items as $item)
    @if ($item->hasChildren())
        @if ($useAccordion)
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
                    />
                </div>
            </details>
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
    @else
        <a
            href="{{ $item->url ?: '#' }}"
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
            <span class="fi-chrome-nav-label truncate">{{ $item->label }}</span>
        </a>
    @endif
@endforeach
