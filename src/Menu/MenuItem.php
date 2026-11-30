<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Menu;

use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Illuminate\View\ComponentAttributeBag;

use function Filament\Support\generate_href_html;

/**
 * Immutable chrome navigation node.
 *
 * Carries the Filament {@see NavigationItem} /
 * {@see NavigationGroup} contract that chrome Blade needs
 * to stay a drop-in for stock nav: badges, new-tab, extra attributes, HTML
 * labels, and group collapsible / collapsed state.
 */
final class MenuItem
{
    /**
     * @param  mixed  $icon  string|BackedEnum|Htmlable|null
     * @param  array<int, MenuItem>  $children
     * @param  string|array<string>|null  $badgeColor
     * @param  array<string, mixed>  $extraAttributes  Item: `getExtraAttributes()`; group: `getExtraSidebarAttributes()`.
     * @param  array<string, mixed>|null  $extraTopbarAttributes  Group `getExtraTopbarAttributes()`; null falls back to `$extraAttributes`.
     * @param  ?string  $groupKey  Filament group label key (`data-group-label` / collapsed-groups store). Null for non-group nodes.
     */
    public function __construct(
        public string $label,
        public ?string $url = null,
        public mixed $icon = null,
        public bool $isActive = false,
        public array $children = [],
        public ?string $badge = null,
        public string | array | null $badgeColor = null,
        public string | Htmlable | null $badgeTooltip = null,
        public bool $shouldOpenUrlInNewTab = false,
        public array $extraAttributes = [],
        public ?array $extraTopbarAttributes = null,
        public ?Htmlable $htmlLabel = null,
        public bool $isCollapsible = true,
        public bool $isCollapsed = false,
        public ?string $groupKey = null,
    ) {}

    /**
     * @param  mixed  $icon  string|BackedEnum|Htmlable|null
     * @param  array<int, MenuItem>  $children
     */
    public static function make(
        string $label,
        ?string $url = null,
        mixed $icon = null,
        bool $isActive = false,
        array $children = [],
    ): self {
        return new self($label, $url, $icon, $isActive, $children);
    }

    public function hasChildren(): bool
    {
        return $this->children !== [];
    }

    public function hasBadge(): bool
    {
        return filled($this->badge);
    }

    /**
     * True when any descendant carries a badge (not this node itself).
     * Used for collapsed-rail group flyout presence indicators.
     */
    public function hasDescendantBadge(): bool
    {
        foreach ($this->children as $child) {
            if ($child->hasBadge() || $child->hasDescendantBadge()) {
                return true;
            }
        }

        return false;
    }

    /**
     * Labeled Filament navigation group root (not an item with child items).
     */
    public function isGroup(): bool
    {
        return $this->groupKey !== null;
    }

    /**
     * Static-mode groups toggle through Filament's `$store.sidebar` collapsed groups.
     */
    public function isStoreCollapsible(): bool
    {
        return $this->isGroup() && $this->isCollapsible;
    }

    /**
     * Label for display: Filament `Htmlable` labels render as HTML; strings escape.
     */
    public function displayLabel(): string | Htmlable
    {
        return $this->htmlLabel ?? $this->label;
    }

    /**
     * `href` (+ `target` / `wire:navigate`) via Filament's helper so `->spa()`,
     * SPA prefetching, URL exceptions, and `openUrlInNewTab()` all match stock.
     */
    public function hrefHtml(bool $hasNestedClickEventHandler = false): Htmlable
    {
        if (blank($this->url)) {
            return new HtmlString('href="#"');
        }

        return generate_href_html(
            $this->url,
            $this->shouldOpenUrlInNewTab,
            hasNestedClickEventHandler: $hasNestedClickEventHandler,
        );
    }

    /**
     * @param  'sidebar'|'topbar'  $context
     */
    public function extraAttributeBag(string $context = 'sidebar'): ComponentAttributeBag
    {
        $attributes = $context === 'topbar'
            ? ($this->extraTopbarAttributes ?? $this->extraAttributes)
            : $this->extraAttributes;

        return new ComponentAttributeBag($attributes);
    }

    /**
     * True when this item or any descendant is active.
     */
    public function isActiveBranch(): bool
    {
        if ($this->isActive) {
            return true;
        }

        foreach ($this->children as $child) {
            if ($child->isActiveBranch()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, MenuItem>  $children
     */
    public function withChildren(array $children): self
    {
        return $this->copyWith(children: $children);
    }

    public function withoutChildren(): self
    {
        return $this->copyWith(children: []);
    }

    public function withActive(bool $isActive): self
    {
        return $this->copyWith(isActive: $isActive);
    }

    /**
     * Return a copy with active flags derived from $activeUrl.
     *
     * Preserves any prior `isActive` (e.g. Filament `routeIs` / `activeWhen`) so
     * resource create/edit/view URLs keep the correct APP / APP_INVERSE L2 root.
     */
    public function withActiveFromUrl(?string $activeUrl): self
    {
        $children = array_map(
            static fn (MenuItem $child): MenuItem => $child->withActiveFromUrl($activeUrl),
            $this->children,
        );

        $selfActive = $activeUrl !== null
            && $this->url !== null
            && self::urlsMatch($this->url, $activeUrl);

        $childActive = false;

        foreach ($children as $child) {
            if ($child->isActiveBranch()) {
                $childActive = true;

                break;
            }
        }

        // Keep Filament-resolved active flags; URL match only adds coverage for
        // synthetic menus and nested resource paths.
        $branchActive = $this->isActive || $selfActive || $childActive;

        return $this->copyWith(
            isActive: $branchActive,
            children: $children,
        );
    }

    private function copyWith(mixed ...$overrides): self
    {
        return new self(...[...get_object_vars($this), ...$overrides]);
    }

    private static function urlsMatch(string $itemUrl, string $activeUrl): bool
    {
        $normalize = static function (string $url): string {
            $path = parse_url($url, PHP_URL_PATH);

            if (! is_string($path) || $path === '') {
                $path = $url;
            }

            return rtrim($path, '/') ?: '/';
        };

        $item = $normalize($itemUrl);
        $active = $normalize($activeUrl);

        if ($item === $active) {
            return true;
        }

        // Nested resource routes: /admin/products/1/edit matches /admin/products.
        // Require ≥2 path segments so panel home `/admin` never prefixes `/admin/*`.
        $segments = array_values(array_filter(explode('/', $item), static fn (string $s): bool => $s !== ''));

        if (count($segments) < 2) {
            return false;
        }

        return str_starts_with($active, $item . '/');
    }
}
