@props([
    'items' => [],
    'theme' => null,
    'layout' => null,
])

@php
    use Coolsam\FilamentChrome\Enums\NavigationType;
    use Coolsam\FilamentChrome\FilamentChrome;

    $plugin = FilamentChrome::tryCurrent();
    $theme ??= $plugin?->getTheme();
    $type = $layout?->navigationType ?? $plugin?->getNavigationType() ?? NavigationType::App;
    $itemClass = $theme?->navigationItem() ?? '';
    $itemActiveClass = $theme?->navigationItemActive() ?? '';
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
>
    <div class="fi-chrome-top-nav__items">
        @foreach ($items as $item)
            @if ($item->hasChildren())
                {{-- Active/theme classes only on the trigger chip — not the wrapper —
                     so Shamar asymmetric radius is not boxed by a square shaded parent. --}}
                <div class="fi-chrome-top-nav__item fi-chrome-top-nav__dropdown">
                    <x-filament::dropdown placement="bottom-start" teleport>
                        <x-slot name="trigger">
                            <button
                                type="button"
                                @class([
                                    'fi-chrome-nav-item fi-chrome-top-nav__trigger',
                                    $itemClass,
                                    'fi-chrome-nav-active' => $item->isActive,
                                    'is-active' => $item->isActive,
                                    $itemActiveClass => $item->isActive,
                                ])
                            >
                                @if ($showIcons)
                                    <x-filament-chrome::nav-icon :icon="$item->icon" />
                                @endif
                                <span class="truncate">{{ $item->label }}</span>
                                <x-filament::icon
                                    icon="heroicon-o-chevron-down"
                                    class="fi-chrome-nav-chevron h-3 w-3 shrink-0 opacity-60"
                                />
                            </button>
                        </x-slot>

                        <x-filament::dropdown.list>
                            @foreach ($item->children as $child)
                                @if ($child->hasChildren())
                                    <x-filament::dropdown.list.item disabled>
                                        <span class="text-xs font-semibold uppercase tracking-wide opacity-60">{{ $child->label }}</span>
                                    </x-filament::dropdown.list.item>
                                    @foreach ($child->children as $leaf)
                                        <x-filament::dropdown.list.item
                                            :color="$leaf->isActive ? 'primary' : 'gray'"
                                            :href="$leaf->url"
                                            tag="a"
                                            :aria-current="$leaf->isActive ? 'page' : null"
                                        >
                                            {{ $leaf->label }}
                                        </x-filament::dropdown.list.item>
                                    @endforeach
                                @else
                                    <x-filament::dropdown.list.item
                                        :color="$child->isActive ? 'primary' : 'gray'"
                                        :href="$child->url"
                                        :icon="$showIcons ? $child->icon : null"
                                        tag="a"
                                        :aria-current="$child->isActive ? 'page' : null"
                                    >
                                        {{ $child->label }}
                                    </x-filament::dropdown.list.item>
                                @endif
                            @endforeach
                        </x-filament::dropdown.list>
                    </x-filament::dropdown>
                </div>
            @else
                <a
                    href="{{ $item->url ?: '#' }}"
                    @class([
                        'fi-chrome-top-nav__item fi-chrome-nav-item',
                        $itemClass,
                        'fi-chrome-nav-active' => $item->isActive,
                        'is-active' => $item->isActive,
                        $itemActiveClass => $item->isActive,
                    ])
                >
                    @if ($showIcons)
                        <x-filament-chrome::nav-icon :icon="$item->icon" />
                    @endif
                    <span class="truncate">{{ $item->label }}</span>
                </a>
            @endif
        @endforeach
    </div>

    <div class="fi-chrome-top-nav__more" hidden>
        <button
            type="button"
            class="fi-chrome-nav-item"
            data-fi-chrome-more-trigger
            aria-haspopup="true"
        >
            {{ __('More') }}
            <x-filament::icon
                icon="heroicon-o-chevron-down"
                class="fi-chrome-nav-chevron h-3 w-3 shrink-0 opacity-60"
            />
        </button>
        <div class="fi-chrome-top-nav__more-menu" hidden></div>
    </div>
</div>
