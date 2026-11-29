@php
    use Coolsam\FilamentChrome\Enums\NavigationType;
    use Coolsam\FilamentChrome\Enums\SideNavMode;

    /** @var \Coolsam\FilamentChrome\FilamentChromePlugin $plugin */
    $type = $plugin->getNavigationType();
    $sideMode = $plugin->getSideNavMode();
    $theme = $plugin->getTheme();
    $accordion = $type->usesSideNavModeOnDesktop() && $sideMode === SideNavMode::Accordion;
@endphp

{{-- Marker opening chrome nav context for SIDE / APP_INVERSE accordion binding --}}
<div
    class="fi-chrome-nav-context {{ $theme->navigation() }}"
    data-fi-chrome-nav-type="{{ $type->value }}"
    @if ($accordion) data-fi-chrome-nav-accordion @endif
></div>
