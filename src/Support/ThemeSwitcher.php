<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Support;

use Closure;
use Coolsam\FilamentChrome\Themes\ChromeTheme;
use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\MidnightGlassTheme;
use Coolsam\FilamentChrome\Themes\NavySidebarTheme;
use Coolsam\FilamentChrome\Themes\NeoBrutalistTheme;
use Coolsam\FilamentChrome\Themes\ObsidianTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Coolsam\FilamentChrome\Themes\SoftNeumorphicTheme;
use Coolsam\FilamentChrome\Themes\WarmForestEditorialTheme;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Themes a user may pick from the theme switcher aside, keyed by theme id.
 *
 * Accepted shapes (mixable):
 * - list: `[SoftFloatingTheme::class, MidnightGlassTheme::class]` — label from `filament-chrome::themes.{id}`,
 *   falling back to a title-cased `id()`
 * - class-keyed map: `[SoftFloatingTheme::class => 'Soft Floating']` — string, Htmlable, or Closure label
 * - instances: `[SoftFloatingTheme::make()]` for customised themes
 *
 * Labels resolve when the switcher renders, so closures and translation keys follow the request locale.
 */
final class ThemeSwitcher
{
    /**
     * @var list<class-string<ChromeTheme>>
     */
    public const BUNDLED_THEMES = [
        DefaultTheme::class,
        ShamarTheme::class,
        HarborTheme::class,
        ObsidianTheme::class,
        SoftFloatingTheme::class,
        SoftNeumorphicTheme::class,
        MidnightGlassTheme::class,
        NeoBrutalistTheme::class,
        NavySidebarTheme::class,
        WarmForestEditorialTheme::class,
    ];

    /**
     * @param  array<string, ChromeTheme>  $themes
     * @param  array<string, string|Htmlable|Closure|null>  $labels
     */
    private function __construct(
        private readonly array $themes,
        private readonly array $labels,
    ) {}

    /**
     * @param  array<int|class-string<ChromeTheme>, class-string<ChromeTheme>|ChromeTheme|string|Htmlable|Closure>  $themes
     */
    public static function make(array $themes): self
    {
        if ($themes === []) {
            throw new InvalidArgumentException('themeSwitcher() needs at least one theme; pass false to disable it.');
        }

        $resolvedThemes = [];
        $labels = [];

        foreach ($themes as $key => $value) {
            if (is_string($key)) {
                $theme = self::instantiate($key);
                $label = $value;
            } else {
                $theme = $value instanceof ChromeTheme ? $value : self::instantiate($value);
                $label = null;
            }

            if ($label !== null && ! is_string($label) && ! $label instanceof Htmlable && ! $label instanceof Closure) {
                throw new InvalidArgumentException("Theme switcher label for [{$key}] must be a string, Htmlable, or Closure.");
            }

            $id = $theme->id();
            $resolvedThemes[$id] = $theme;
            $labels[$id] = filled($label) ? $label : null;
        }

        return new self($resolvedThemes, $labels);
    }

    /**
     * `soft-floating` → `Soft Floating`.
     */
    public static function labelFromId(string $id): string
    {
        return Str::of($id)->replace(['-', '_'], ' ')->squish()->title()->toString();
    }

    /**
     * @return array<string, ChromeTheme>
     */
    public function themes(): array
    {
        return $this->themes;
    }

    /**
     * @return array<string, string|Htmlable>
     */
    public function labels(): array
    {
        return collect($this->themes)
            ->map(fn (ChromeTheme $theme, string $id): string | Htmlable => $this->resolveLabel($id))
            ->all();
    }

    public function label(string $id): string | Htmlable | null
    {
        return $this->has($id) ? $this->resolveLabel($id) : null;
    }

    private function resolveLabel(string $id): string | Htmlable
    {
        $label = $this->labels[$id] ?? null;

        if ($label instanceof Closure) {
            $label = $label($this->themes[$id]);
        }

        if (is_string($label) || $label instanceof Htmlable) {
            return $label;
        }

        $key = "filament-chrome::themes.{$id}";

        return Lang::has($key) ? (string) __($key) : self::labelFromId($id);
    }

    public function has(?string $id): bool
    {
        return $id !== null && isset($this->themes[$id]);
    }

    public function find(?string $id): ?ChromeTheme
    {
        return $id === null ? null : ($this->themes[$id] ?? null);
    }

    /**
     * The panel's configured theme when it is offered, otherwise the first switcher theme.
     */
    public function defaultTheme(ChromeTheme $configured): ChromeTheme
    {
        if ($this->has($configured->id())) {
            return $configured;
        }

        return $this->themes[array_key_first($this->themes)];
    }

    private static function instantiate(mixed $class): ChromeTheme
    {
        if (! is_string($class) || ! is_subclass_of($class, ChromeTheme::class)) {
            $name = is_string($class) ? $class : get_debug_type($class);

            throw new InvalidArgumentException("Theme switcher entry [{$name}] must implement " . ChromeTheme::class . '.');
        }

        return method_exists($class, 'make') ? $class::make() : new $class;
    }
}
