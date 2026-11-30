<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Livewire;

use Coolsam\FilamentChrome\FilamentChrome;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Support\ColorFactory;
use Coolsam\FilamentChrome\Support\ThemePreferences;
use Coolsam\FilamentChrome\Support\ThemePreferenceStore;
use Coolsam\FilamentChrome\Themes\ChromeTheme;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Radio;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;
use Livewire\Component;
use RuntimeException;

/**
 * Theme switcher aside: pick a chrome theme plus light / dark primary + accent.
 *
 * Opened by the trigger button (rendered in a panel render hook) via the
 * {@see OPEN_EVENT} Livewire event; applying reloads the page so the theme
 * stylesheet, body attributes and navigation layout re-render server-side.
 */
class ChromeThemeSwitcher extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public const NAME = 'coolsam.filament-chrome.theme-switcher';

    public const OPEN_EVENT = 'filament-chrome-open-theme-switcher';

    #[On(self::OPEN_EVENT)]
    public function openThemeSwitcher(): void
    {
        $this->mountAction('themeSwitcher');
    }

    public function themeSwitcherAction(): Action
    {
        return Action::make('themeSwitcher')
            ->label(__('filament-chrome::theme-switcher.trigger'))
            ->icon(Heroicon::OutlinedSwatch)
            ->slideOver()
            ->modalWidth(Width::Medium)
            ->modalIcon(Heroicon::OutlinedSwatch)
            ->modalHeading(__('filament-chrome::theme-switcher.heading'))
            ->modalDescription(__('filament-chrome::theme-switcher.description'))
            ->modalSubmitActionLabel(__('filament-chrome::theme-switcher.apply'))
            ->fillForm(fn (): array => [
                ...$this->plugin()->getThemePreferences()->toArray(),
                'theme' => $this->plugin()->getTheme()->id(),
            ])
            ->schema(fn (): array => $this->formSchema())
            ->extraModalFooterActions([
                Action::make('resetThemeSwitcher')
                    ->label(__('filament-chrome::theme-switcher.reset'))
                    ->color('gray')
                    ->cancelParentActions()
                    ->action(fn () => $this->resetPreferences()),
            ])
            ->action(fn (array $data) => $this->savePreferences($data));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function savePreferences(array $data): void
    {
        $plugin = $this->plugin();
        $preferences = ThemePreferences::fromArray($data);

        if (! $plugin->getThemeSwitcher()?->has($preferences->theme)) {
            $preferences = new ThemePreferences(
                theme: null,
                primary: $preferences->primary,
                darkPrimary: $preferences->darkPrimary,
                accent: $preferences->accent,
                darkAccent: $preferences->darkAccent,
            );
        }

        ThemePreferenceStore::save($this->panelId($plugin), $preferences);

        $this->reloadPage();
    }

    public function resetPreferences(): void
    {
        ThemePreferenceStore::forget($this->panelId($this->plugin()));

        $this->reloadPage();
    }

    #[Unexposed]
    public function render(): View
    {
        return view('filament-chrome::livewire.theme-switcher');
    }

    /**
     * @return array<int, Radio|Section>
     */
    protected function formSchema(): array
    {
        $plugin = $this->plugin();
        $switcher = $plugin->getThemeSwitcher();
        $themes = $switcher?->themes() ?? [];
        $defaults = $this->defaultColors($plugin);

        return [
            Radio::make('theme')
                ->label(__('filament-chrome::theme-switcher.theme'))
                ->options(collect($themes)->map(fn (ChromeTheme $theme, string $id): string => $this->themeOptionLabel(
                    $switcher?->label($id) ?? $id,
                ))->all())
                ->descriptions(collect($themes)->map(fn (ChromeTheme $theme): HtmlString => $this->themeOptionDescription($theme))->all())
                ->in(array_keys($themes))
                ->required(),
            Section::make(__('filament-chrome::theme-switcher.light'))
                ->description(__('filament-chrome::theme-switcher.colors_hint'))
                ->icon(Heroicon::OutlinedSun)
                ->compact()
                ->columns(2)
                ->schema([
                    $this->colorPicker('primary', 'primary', $defaults['primary']),
                    $this->colorPicker('accent', 'accent', $defaults['accent']),
                ]),
            Section::make(__('filament-chrome::theme-switcher.dark'))
                ->description(__('filament-chrome::theme-switcher.colors_hint'))
                ->icon(Heroicon::OutlinedMoon)
                ->compact()
                ->columns(2)
                ->schema([
                    $this->colorPicker('darkPrimary', 'primary', $defaults['darkPrimary']),
                    $this->colorPicker('darkAccent', 'accent', $defaults['darkAccent']),
                ]),
        ];
    }

    protected function colorPicker(string $name, string $labelKey, ?string $placeholder): ColorPicker
    {
        return ColorPicker::make($name)
            ->label(__("filament-chrome::theme-switcher.{$labelKey}"))
            ->hex()
            ->placeholder($placeholder)
            ->regex('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/')
            ->nullable();
    }

    /**
     * Plugin / theme fallbacks (ignoring the user's choice) shown as placeholders.
     *
     * @return array{primary: ?string, accent: ?string, darkPrimary: ?string, darkAccent: ?string}
     */
    protected function defaultColors(FilamentChromePlugin $plugin): array
    {
        $tokens = $plugin->getTheme()->tokens();

        return [
            'primary' => $plugin->getPrimary() ?? ColorFactory::normalizeHex($tokens['primary'] ?? null),
            'accent' => $plugin->getAccent() ?? ColorFactory::normalizeHex($tokens['accent'] ?? null),
            'darkPrimary' => $plugin->getDarkPrimary() ?? ColorFactory::normalizeHex($tokens['darkPrimary'] ?? null),
            'darkAccent' => $plugin->getDarkAccent(),
        ];
    }

    protected function themeOptionLabel(string | Htmlable $label): string
    {
        return $label instanceof Htmlable ? trim(strip_tags($label->toHtml())) : $label;
    }

    /**
     * Palette swatches from the theme tokens plus the light / dark mode it targets.
     */
    protected function themeOptionDescription(ChromeTheme $theme): HtmlString
    {
        $tokens = $theme->tokens();
        $swatches = collect([
            $tokens['primary'] ?? null,
            $tokens['accent'] ?? null,
            $tokens['surface'] ?? null,
            $tokens['darkSurface'] ?? null,
        ])
            ->map(fn (?string $color): ?string => ColorFactory::normalizeHex($color))
            ->filter()
            ->unique()
            ->map(fn (string $color): string => '<span class="fi-chrome-theme-switcher-swatch" style="display:inline-block;width:0.875rem;height:0.875rem;border-radius:9999px;background:' . $color . ';box-shadow:inset 0 0 0 1px rgb(0 0 0 / 0.15)"></span>')
            ->implode('');

        return new HtmlString(
            '<span class="fi-chrome-theme-switcher-option" style="display:inline-flex;align-items:center;gap:0.5rem">'
            . ($swatches !== '' ? '<span style="display:inline-flex;gap:0.125rem">' . $swatches . '</span>' : '')
            . '<span>' . e(__('filament-chrome::theme-switcher.base.' . $theme->base())) . '</span>'
            . '</span>',
        );
    }

    protected function reloadPage(): void
    {
        $this->js('window.location.reload()');
    }

    protected function plugin(): FilamentChromePlugin
    {
        $plugin = FilamentChrome::tryCurrent();

        if (! $plugin?->hasThemeSwitcher()) {
            throw new RuntimeException('The Filament Chrome theme switcher is not enabled on the current panel.');
        }

        return $plugin;
    }

    protected function panelId(FilamentChromePlugin $plugin): string
    {
        return $plugin->getPanelId() ?? filament()->getCurrentPanel()?->getId() ?? 'default';
    }
}
