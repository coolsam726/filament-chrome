<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Support;

/**
 * A user's theme switcher choice: theme id plus optional light / dark brand colors.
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
        );
    }

    /**
     * @return array{theme: ?string, primary: ?string, darkPrimary: ?string, accent: ?string, darkAccent: ?string}
     */
    public function toArray(): array
    {
        return [
            'theme' => $this->theme,
            'primary' => $this->primary,
            'darkPrimary' => $this->darkPrimary,
            'accent' => $this->accent,
            'darkAccent' => $this->darkAccent,
        ];
    }

    public function isEmpty(): bool
    {
        return array_filter($this->toArray()) === [];
    }

    private static function color(mixed $value): ?string
    {
        return is_string($value) ? ColorFactory::normalizeHex($value) : null;
    }
}
