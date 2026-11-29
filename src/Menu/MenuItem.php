<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Menu;

final class MenuItem
{
    /**
     * @param  mixed  $icon  string|BackedEnum|Htmlable|null
     * @param  array<int, MenuItem>  $children
     */
    public function __construct(
        public string $label,
        public ?string $url = null,
        public mixed $icon = null,
        public bool $isActive = false,
        public array $children = [],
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

        return new self(
            label: $this->label,
            url: $this->url,
            icon: $this->icon,
            isActive: $branchActive,
            children: $children,
        );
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
