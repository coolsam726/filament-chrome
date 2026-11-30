<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Livewire;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\FilamentChrome;
use Coolsam\FilamentChrome\Menu\NavigationBridge;
use Filament\Livewire\Topbar as FilamentTopbar;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Contracts\View\View;

class ChromeTopbar extends FilamentTopbar
{
    #[Unexposed]
    public function render(): View
    {
        $plugin = FilamentChrome::tryCurrent();
        $layout = NavigationBridge::layout();
        $type = $plugin?->getNavigationType() ?? NavigationType::App;

        // APP: top strip = active L1 children. APP_INVERSE / TOP: L1 roots.
        $chromeTopItems = match ($type) {
            NavigationType::App => $layout->menuSecondary,
            NavigationType::AppInverse, NavigationType::Top => $layout->menuRoots,
            default => [],
        };

        // Do not mount empty top-nav chrome (APP leaf L1 leaves a blank strip /
        // Soft Floating floated pill with reserved height).
        $chromeShowsTopNav = in_array($type, [
            NavigationType::App,
            NavigationType::AppInverse,
            NavigationType::Top,
        ], true) && $chromeTopItems !== [];

        return view('filament-chrome::livewire.topbar', [
            'chromePlugin' => $plugin,
            'chromeLayout' => $layout,
            'chromeTheme' => $plugin?->getTheme(),
            'chromeShowsTopNav' => $chromeShowsTopNav,
            'chromeTopItems' => $chromeTopItems,
            // TOP / APP_INVERSE empty secondary: no docked sidebar to collapse.
            'chromeSidebarOffcanvas' => $plugin?->resolveSidebarOffcanvas($layout) ?? $layout->sidebarOffcanvas,
        ]);
    }
}
