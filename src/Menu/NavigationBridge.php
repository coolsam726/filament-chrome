<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Menu;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChrome;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;

final class NavigationBridge
{
    /**
     * Convert Filament panel navigation into chrome MenuItem roots.
     *
     * @param  array<int|string, NavigationGroup>|null  $navigation
     * @return list<MenuItem>
     */
    public static function toMenuRoots(?array $navigation = null): array
    {
        $navigation ??= Filament::getNavigation();
        $roots = [];

        foreach ($navigation as $group) {
            if (! $group instanceof NavigationGroup) {
                continue;
            }

            $label = self::stringifyLabel($group->getLabel());
            $items = self::listOf($group->getItems());

            if ($label !== null && $label !== '') {
                $children = array_map(
                    static fn (NavigationItem $item): MenuItem => self::fromNavigationItem($item),
                    array_values(array_filter(
                        $items,
                        static fn (mixed $item): bool => $item instanceof NavigationItem,
                    )),
                );

                $url = self::firstUrl($children);

                $roots[] = new MenuItem(
                    label: $label,
                    url: $url,
                    icon: self::resolveGroupIcon($group->getIcon(), $children),
                    isActive: $group->isActive(),
                    children: $children,
                );

                continue;
            }

            foreach ($items as $item) {
                if ($item instanceof NavigationItem) {
                    $roots[] = self::fromNavigationItem($item);
                }
            }
        }

        return $roots;
    }

    public static function layout(
        ?NavigationType $navigationType = null,
        ?SideNavMode $sideNavMode = null,
        ?string $activeUrl = null,
        ?array $navigation = null,
    ): MenuLayout {
        $plugin = FilamentChrome::tryCurrent();

        return MenuLayout::resolve(
            roots: self::toMenuRoots($navigation),
            navigationType: $navigationType ?? $plugin?->getNavigationType() ?? NavigationType::App,
            sideNavMode: $sideNavMode ?? $plugin?->getSideNavMode() ?? SideNavMode::Accordion,
            activeUrl: $activeUrl ?? request()->url(),
        );
    }

    public static function fromNavigationItem(NavigationItem $item): MenuItem
    {
        $children = array_map(
            static fn (NavigationItem $child): MenuItem => self::fromNavigationItem($child),
            array_values(array_filter(
                self::listOf($item->getChildItems()),
                static fn (mixed $child): bool => $child instanceof NavigationItem,
            )),
        );

        $url = null;

        try {
            $url = $item->getUrl();
        } catch (\Throwable) {
            $url = null;
        }

        return new MenuItem(
            label: self::stringifyLabel($item->getLabel()) ?? '',
            url: $url,
            icon: $item->isActive()
                ? ($item->getActiveIcon() ?? $item->getIcon())
                : $item->getIcon(),
            isActive: $item->isActive() || $item->hasActiveChildItems(),
            children: $children,
        );
    }

    /**
     * @param  list<MenuItem>  $items
     */
    private static function firstUrl(array $items): ?string
    {
        foreach ($items as $item) {
            if (filled($item->url)) {
                return $item->url;
            }

            $nested = self::firstUrl($item->children);

            if ($nested !== null) {
                return $nested;
            }
        }

        return null;
    }

    /**
     * Group headers often have no icon in Filament; fall back to the first
     * child icon, then squares-2x2 (Shamar / Heroicons default).
     *
     * @param  list<MenuItem>  $children
     */
    private static function resolveGroupIcon(mixed $groupIcon, array $children): mixed
    {
        if ($groupIcon !== null && $groupIcon !== '') {
            return $groupIcon;
        }

        foreach ($children as $child) {
            if ($child->icon !== null && $child->icon !== '') {
                return $child->icon;
            }
        }

        return 'heroicon-o-squares-2x2';
    }

    private static function stringifyLabel(mixed $label): ?string
    {
        if ($label === null) {
            return null;
        }

        if ($label instanceof Htmlable) {
            return trim(strip_tags($label->toHtml()));
        }

        return is_string($label) ? $label : (string) $label;
    }

    /**
     * Normalize Filament `array|Arrayable` item bags (live nav uses Collections).
     *
     * `Arr::wrap()` must not be used here: wrapping a Collection nests the whole
     * bag as a single element, so `instanceof NavigationItem` filters drop everything.
     *
     * @return list<mixed>
     */
    private static function listOf(mixed $value): array
    {
        if ($value instanceof Collection) {
            return array_values($value->all());
        }

        if ($value instanceof Arrayable) {
            return array_values($value->toArray());
        }

        if (is_array($value)) {
            return array_values($value);
        }

        if ($value === null) {
            return [];
        }

        return [$value];
    }
}
