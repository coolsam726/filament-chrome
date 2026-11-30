<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Enums;

enum SideNavMode: string
{
    case Accordion = 'accordion';
    case Static = 'static';

    /**
     * Normalize aliases to a canonical SideNavMode.
     *
     * Applies to SIDE and APP_INVERSE desktop trees, and to the mobile full-tree
     * drawer for every navigation type. APP desktop L1 ignores this.
     * Static keeps groups open; Accordion nests exclusive <details> at every
     * level that has children.
     */
    public static function normalize(
        SideNavMode | string | null $value,
        self $fallback = self::Accordion,
    ): self {
        if ($value instanceof self) {
            return $value;
        }

        if ($value === null || trim((string) $value) === '') {
            return $fallback;
        }

        $key = strtolower(trim((string) $value));

        return match ($key) {
            'accordion' => self::Accordion,
            'static' => self::Static,
            default => $fallback,
        };
    }
}
