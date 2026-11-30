@php
    /** @var \Coolsam\FilamentChrome\FilamentChromePlugin $plugin */
    /** @var \Coolsam\FilamentChrome\Themes\ChromeTheme $theme */
    /** @var string $brandingCss */

    $googleFonts = $theme->googleFonts();
    $googleFontsHref = null;

    if ($googleFonts !== []) {
        $query = collect($googleFonts)
            ->map(fn (string $name): string => 'family=' . rawurlencode(trim($name)) . ':wght@400;500;600;700')
            ->implode('&');
        $googleFontsHref = 'https://fonts.googleapis.com/css2?' . $query . '&display=swap';
    }

    $stylesheet = $theme->stylesheet();
    $extraCss = $theme->extraCss();
    // Plugin accent wins; otherwise theme token (Shamar default #286291).
    $accent = $plugin->getAccent() ?? ($theme->tokens()['accent'] ?? null);
@endphp

@if ($googleFontsHref)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $googleFontsHref }}" rel="stylesheet" />
@endif

@if (filled($stylesheet) && (str_starts_with($stylesheet, 'http') || str_starts_with($stylesheet, '/')))
    <link rel="stylesheet" href="{{ $stylesheet }}" />
@endif

{{--
  Re-link the theme pack after Filament app.css (STYLES_AFTER). FilamentAsset also
  registers the pack early; this late link guarantees dual/inset paint wins when
  stock components set composite --tw-shadow rings after the first theme <link>.
--}}
@php
    $themePackHref = null;

    if (
        filled($stylesheet)
        && ! str_starts_with((string) $stylesheet, 'http')
        && ! str_starts_with((string) $stylesheet, '/')
        && ! str_contains((string) $stylesheet, '/')
    ) {
        try {
            $themePackHref = \Filament\Support\Facades\FilamentAsset::getStyleHref(
                'filament-chrome-' . $theme->id(),
                'coolsam/filament-chrome',
            );
        } catch (\Throwable) {
            $themePackHref = null;
        }
    }
@endphp
@if (filled($themePackHref))
    <link
        rel="stylesheet"
        href="{{ $themePackHref }}"
        data-navigate-track
        data-fi-chrome-theme-override
    />
@endif

@if (filled($accent) || filled($extraCss) || filled($brandingCss))
    <style data-fi-chrome-branding>
        @if (filled($accent))
            :root {
                --fi-chrome-accent: {{ $accent }};
            }
        @endif
        {!! $extraCss !!}
        {!! $brandingCss !!}
    </style>
@endif
