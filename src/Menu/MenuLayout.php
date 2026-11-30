<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Menu;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;

/**
 * Pure PHP menu splitter for Filament Chrome navigation modes.
 *
 * - APP: roots = L1; secondary = active L1 children (shown in top bar)
 * - APP_INVERSE: same split; flat secondary in sidebar; offcanvas when empty
 * - SIDE: full tree on roots; secondary empty; sideNavMode applies
 * - TOP: full tree on roots; secondary empty; sidebarOffcanvas true
 * - menuTree: always the full active-resolved tree (mobile drawer for every mode)
 */
final class MenuLayout
{
    /**
     * @param  array<int, MenuItem>  $menuRoots
     * @param  array<int, MenuItem>  $menuSecondary
     * @param  array<int, MenuItem>  $menuTree
     */
    public function __construct(
        public readonly array $menuRoots,
        public readonly array $menuSecondary,
        public readonly ?MenuItem $menuActiveRoot,
        public readonly bool $sidebarOffcanvas,
        public readonly NavigationType $navigationType,
        public readonly SideNavMode $sideNavMode,
        public readonly array $menuTree = [],
    ) {}

    /**
     * @param  array<int, MenuItem>  $roots
     */
    public static function resolve(
        array $roots,
        NavigationType | string | null $navigationType = NavigationType::App,
        SideNavMode | string | null $sideNavMode = SideNavMode::Accordion,
        ?string $activeUrl = null,
    ): self {
        $type = NavigationType::normalize($navigationType);
        $mode = SideNavMode::normalize($sideNavMode);

        $resolvedRoots = array_map(
            static fn (MenuItem $item): MenuItem => $activeUrl !== null
                ? $item->withActiveFromUrl($activeUrl)
                : $item,
            $roots,
        );

        return match ($type) {
            NavigationType::App => self::forApp($resolvedRoots, $type, $mode),
            NavigationType::AppInverse => self::forAppInverse($resolvedRoots, $type, $mode),
            NavigationType::Side => self::forSide($resolvedRoots, $type, $mode),
            NavigationType::Top => self::forTop($resolvedRoots, $type, $mode),
        };
    }

    /**
     * @param  array<int, MenuItem>  $roots
     */
    private static function forApp(array $roots, NavigationType $type, SideNavMode $mode): self
    {
        $activeRoot = self::findActiveRoot($roots);
        $secondary = $activeRoot?->children ?? [];

        // L1 only on roots for APP sidebar.
        $l1Roots = array_map(
            static fn (MenuItem $root): MenuItem => new MenuItem(
                label: $root->label,
                url: $root->url,
                icon: $root->icon,
                isActive: $root->isActive,
                children: [],
            ),
            $roots,
        );

        return new self(
            menuRoots: $l1Roots,
            menuSecondary: $secondary,
            menuActiveRoot: $activeRoot,
            sidebarOffcanvas: false,
            navigationType: $type,
            sideNavMode: $mode,
            menuTree: $roots,
        );
    }

    /**
     * @param  array<int, MenuItem>  $roots
     */
    private static function forAppInverse(array $roots, NavigationType $type, SideNavMode $mode): self
    {
        $activeRoot = self::findActiveRoot($roots);
        $secondary = $activeRoot?->children ?? [];

        $l1Roots = array_map(
            static fn (MenuItem $root): MenuItem => new MenuItem(
                label: $root->label,
                url: $root->url,
                icon: $root->icon,
                isActive: $root->isActive,
                children: [],
            ),
            $roots,
        );

        return new self(
            menuRoots: $l1Roots,
            menuSecondary: $secondary,
            menuActiveRoot: $activeRoot,
            sidebarOffcanvas: $secondary === [],
            navigationType: $type,
            sideNavMode: $mode,
            menuTree: $roots,
        );
    }

    /**
     * @param  array<int, MenuItem>  $roots
     */
    private static function forSide(array $roots, NavigationType $type, SideNavMode $mode): self
    {
        $activeRoot = self::findActiveRoot($roots);

        return new self(
            menuRoots: $roots,
            menuSecondary: [],
            menuActiveRoot: $activeRoot,
            sidebarOffcanvas: false,
            navigationType: $type,
            sideNavMode: $mode,
            menuTree: $roots,
        );
    }

    /**
     * @param  array<int, MenuItem>  $roots
     */
    private static function forTop(array $roots, NavigationType $type, SideNavMode $mode): self
    {
        $activeRoot = self::findActiveRoot($roots);

        return new self(
            menuRoots: $roots,
            menuSecondary: [],
            menuActiveRoot: $activeRoot,
            sidebarOffcanvas: true,
            navigationType: $type,
            sideNavMode: $mode,
            menuTree: $roots,
        );
    }

    /**
     * Prefer the most specific active root (longest URL) so overlapping
     * prefixes never steal APP / APP_INVERSE secondary from a deeper group.
     *
     * @param  array<int, MenuItem>  $roots
     */
    private static function findActiveRoot(array $roots): ?MenuItem
    {
        $active = null;
        $bestLength = -1;

        foreach ($roots as $root) {
            if (! $root->isActiveBranch()) {
                continue;
            }

            $length = strlen((string) ($root->url ?? ''));

            if ($active === null || $length > $bestLength) {
                $active = $root;
                $bestLength = $length;
            }
        }

        return $active;
    }
}
