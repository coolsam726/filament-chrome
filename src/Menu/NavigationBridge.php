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
     * Nesting rule — parent URL + children:
     * When a Filament item is both navigable (has a URL / active target) and a
     * parent of child items (e.g. Products with Variants/Archived via
     * `$navigationParentItem`), Filament keeps the URL on the parent while
     * attaching children. Chrome render paths treat any node with children as
     * an accordion/group summary (not an `<a>`), which would swallow the
     * Products list link. {@see self::ensureNavigableParentLeaves()} therefore
     * prepends an explicit first leaf (same label + URL) under that parent so
     * TOP dropdowns, SIDE/APP trees, and mobile full-tree all expose a clickable
     * Products item. Parents with children but no URL stay summary-only.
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

            $rawLabel = $group->getLabel();
            $label = self::stringifyLabel($rawLabel);
            $items = self::listOf($group->getItems());

            if ($label !== null && $label !== '') {
                $children = array_map(
                    static fn (NavigationItem $item): MenuItem => self::fromNavigationItem($item),
                    array_values(array_filter(
                        $items,
                        static fn (mixed $item): bool => $item instanceof NavigationItem,
                    )),
                );

                $children = self::ensureNavigableParentLeaves($children);
                $url = self::firstUrl($children);

                $roots[] = new MenuItem(
                    label: $label,
                    url: $url,
                    icon: self::resolveGroupIcon($group->getIcon(), $children),
                    isActive: $group->isActive(),
                    children: $children,
                    extraAttributes: $group->getExtraSidebarAttributes(),
                    extraTopbarAttributes: $group->getExtraTopbarAttributes(),
                    htmlLabel: $rawLabel instanceof Htmlable ? $rawLabel : null,
                    isCollapsible: self::isGroupCollapsible($group),
                    isCollapsed: $group->isCollapsed(),
                    groupKey: self::groupKey($rawLabel),
                );

                continue;
            }

            // Ungrouped Filament items (no group label) — normalize parents with
            // URL + children. Do NOT run this on labeled group roots: those borrow
            // firstUrl() for APP L1 navigation and must stay summary-only groups.
            $ungrouped = [];

            foreach ($items as $item) {
                if ($item instanceof NavigationItem) {
                    $ungrouped[] = self::fromNavigationItem($item);
                }
            }

            foreach (self::ensureNavigableParentLeaves($ungrouped) as $root) {
                $roots[] = $root;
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

        // Branch-active includes descendants; the synthetic leaf (if any) uses
        // self-active only so Variants/Archived do not paint the Products leaf.
        $selfActive = $item->isActive();
        $rawLabel = $item->getLabel();
        $badge = $item->getBadge();

        return new MenuItem(
            label: self::stringifyLabel($rawLabel) ?? '',
            url: $url,
            icon: $selfActive
                ? ($item->getActiveIcon() ?? $item->getIcon())
                : $item->getIcon(),
            isActive: $selfActive || $item->hasActiveChildItems(),
            children: $children,
            badge: $badge,
            badgeColor: $item->getBadgeColor($badge),
            badgeTooltip: $item->getBadgeTooltip($badge),
            shouldOpenUrlInNewTab: $item->shouldOpenUrlInNewTab(),
            extraAttributes: $item->getExtraAttributes(),
            htmlLabel: $rawLabel instanceof Htmlable ? $rawLabel : null,
        );
    }

    /**
     * For each node that has both a URL and children, prepend a leaf that
     * carries the parent destination so group summaries stay expandable while
     * the list URL remains clickable. Idempotent when a matching leaf already
     * exists as the first child.
     *
     * @param  list<MenuItem>  $items
     * @return list<MenuItem>
     */
    public static function ensureNavigableParentLeaves(array $items): array
    {
        $normalized = [];

        foreach ($items as $item) {
            $children = self::ensureNavigableParentLeaves($item->children);

            if ($children !== [] && filled($item->url) && ! self::hasLeadingSelfLeaf($children, $item)) {
                $selfActive = $item->url !== null && (
                    // Prefer exact prior self-active only when no child is active;
                    // URL re-resolution in MenuItem::withActiveFromUrl refines this.
                    $item->isActive && ! self::anyChildActive($children)
                );

                // The leaf is the clickable destination, so it carries the
                // link contract (badge, new tab, extra attributes, HTML label).
                array_unshift($children, new MenuItem(
                    label: $item->label,
                    url: $item->url,
                    icon: null,
                    isActive: $selfActive,
                    children: [],
                    badge: $item->badge,
                    badgeColor: $item->badgeColor,
                    badgeTooltip: $item->badgeTooltip,
                    shouldOpenUrlInNewTab: $item->shouldOpenUrlInNewTab,
                    extraAttributes: $item->extraAttributes,
                    htmlLabel: $item->htmlLabel,
                ));
            }

            $normalized[] = $item->withChildren($children);
        }

        return $normalized;
    }

    /**
     * @param  list<MenuItem>  $children
     */
    private static function hasLeadingSelfLeaf(array $children, MenuItem $parent): bool
    {
        $first = $children[0] ?? null;

        if ($first === null || $first->hasChildren()) {
            return false;
        }

        return $first->label === $parent->label
            && $first->url !== null
            && $parent->url !== null
            && rtrim($first->url, '/') === rtrim($parent->url, '/');
    }

    /**
     * @param  list<MenuItem>  $children
     */
    private static function anyChildActive(array $children): bool
    {
        foreach ($children as $child) {
            if ($child->isActiveBranch()) {
                return true;
            }
        }

        return false;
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
            return trim(html_entity_decode(strip_tags($label->toHtml()), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        return is_string($label) ? $label : (string) $label;
    }

    /**
     * Unset `collapsible()` defers to the current panel; default true outside one.
     */
    private static function isGroupCollapsible(NavigationGroup $group): bool
    {
        try {
            return $group->isCollapsible();
        } catch (\Throwable) {
            return true;
        }
    }

    /**
     * Same key Filament stores in `filament:sidebar:collapsed_groups` and
     * emits as `data-group-label` (raw label HTML for Htmlable labels).
     */
    private static function groupKey(mixed $label): ?string
    {
        if ($label instanceof Htmlable) {
            return $label->toHtml();
        }

        return filled($label) ? (string) $label : null;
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
