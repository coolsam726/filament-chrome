<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Support;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;

/**
 * A user's theme switcher choice: theme id, optional brand colors, and optional
 * navigation overrides (navigation type, side-nav mode, treeline).
 *
 * Colors are normalized to `#rrggbb` (anything else is dropped), so values are
 * safe to emit straight into CSS. Null means "use the plugin / theme default".
 */
final readonly class ThemePreferences
{
    public function __construct(
        public ?string $theme = null,
        public ?string $primary = null,
        public ?string $darkPrimary = null,
        public ?string $accent = null,
        public ?string $darkAccent = null,
        public ?NavigationType $navigationType = null,
        public ?SideNavMode $sideNavMode = null,
        public ?bool $treeline = null,
    ) {}

    public static function fromArray(mixed $data): self
    {
        if (! is_array($data)) {
            return new self;
        }

        $theme = $data['theme'] ?? null;

        return new self(
            theme: is_string($theme) && filled($theme) ? trim($theme) : null,
            primary: self::color($data['primary'] ?? null),
            darkPrimary: self::color($data['darkPrimary'] ?? null),
            accent: self::color($data['accent'] ?? null),
            darkAccent: self::color($data['darkAccent'] ?? null),
            navigationType: self::navigationType($data['navigationType'] ?? null),
            sideNavMode: self::sideNavMode($data['sideNavMode'] ?? null),
            treeline: self::treeline($data['treeline'] ?? null),
        );
    }

    /**
     * @return array{theme: ?string, primary: ?string, darkPrimary: ?string, accent: ?string, darkAccent: ?string, navigationType: ?string, sideNavMode: ?string, treeline: ?bool}
     */
    public function toArray(): array
    {
        return [
            'theme' => $this->theme,
            'primary' => $this->primary,
            'darkPrimary' => $this->darkPrimary,
            'accent' => $this->accent,
            'darkAccent' => $this->darkAccent,
            'navigationType' => $this->navigationType?->value,
            'sideNavMode' => $this->sideNavMode?->value,
            'treeline' => $this->treeline,
        ];
    }

    public function isEmpty(): bool
    {
        return array_filter($this->toArray(), static fn (mixed $value): bool => $value !== null && $value !== '') === [];
    }

    private static function color(mixed $value): ?string
    {
        return is_string($value) ? ColorFactory::normalizeHex($value) : null;
    }

    private static function navigationType(mixed $value): ?NavigationType
    {
        if ($value instanceof NavigationType) {
            return $value;
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $key = strtolower(trim($value));

        return match ($key) {
            'side', 'sidebar' => NavigationType::Side,
            'top' => NavigationType::Top,
            'app' => NavigationType::App,
            'inverse', 'app_inverse', 'appinverse' => NavigationType::AppInverse,
            default => null,
        };
    }

    private static function sideNavMode(mixed $value): ?SideNavMode
    {
        if ($value instanceof SideNavMode) {
            return $value;
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return SideNavMode::tryFrom(strtolower(trim($value)));
    }

    private static function treeline(mixed $value): ?bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if ($value === null || $value === '') {
            return null;
        }

        return match (true) {
            $value === 1, $value === '1', $value === 'true', $value === 'on' => true,
            $value === 0, $value === '0', $value === 'false', $value === 'off' => false,
            default => null,
        };
    }
}
