<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Enums;

enum NavigationType: string
{
    case Side = 'side';
    case Top = 'top';
    case App = 'app';
    case AppInverse = 'inverse';

    /**
     * Normalize aliases to a canonical NavigationType.
     *
     * Accepts: side, sidebar, top, app, inverse, app_inverse, and case variants.
     */
    public static function normalize(
        NavigationType | string | null $value,
        self $fallback = self::App,
    ): self {
        if ($value instanceof self) {
            return $value;
        }

        if ($value === null || trim((string) $value) === '') {
            return $fallback;
        }

        $key = strtolower(trim((string) $value));

        return match ($key) {
            'side', 'sidebar' => self::Side,
            'top' => self::Top,
            'app' => self::App,
            'inverse', 'app_inverse', 'appinverse' => self::AppInverse,
            default => $fallback,
        };
    }

    /**
     * Accordion/static side-nav mode applies to SIDE and APP_INVERSE desktop trees.
     * APP desktop L1 list ignores it; TOP never honors SideNavMode (topbar dropdown
     * and TOP mobile tree are always nested accordion). APP/APP_INVERSE mobile
     * drawers still honor SideNavMode; SIDE desktop/mobile honor it too.
     */
    public function usesSideNavModeOnDesktop(): bool
    {
        return $this === self::Side || $this === self::AppInverse;
    }
}
