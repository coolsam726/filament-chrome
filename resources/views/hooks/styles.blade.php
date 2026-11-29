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
