<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Livewire;

use Coolsam\FilamentChrome\FilamentChrome;
use Coolsam\FilamentChrome\Menu\MenuLayout;
use Coolsam\FilamentChrome\Menu\NavigationBridge;
use Filament\Livewire\Sidebar as FilamentSidebar;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Contracts\View\View;

class ChromeSidebar extends FilamentSidebar
{
    #[Unexposed]
    public function render(): View
    {
        $plugin = FilamentChrome::tryCurrent();
        $layout = NavigationBridge::layout();

        return view('filament-chrome::livewire.sidebar', [
            'chromePlugin' => $plugin,
            'chromeLayout' => $layout,
            'chromeTheme' => $plugin?->getTheme(),
            'chromeShowsTopNav' => $plugin?->showsChromeTopNav() ?? false,
            'sidebarOffcanvas' => $plugin?->resolveSidebarOffcanvas($layout) ?? $layout->sidebarOffcanvas,
        ]);
    }

    public function getChromeLayout(): MenuLayout
    {
        return NavigationBridge::layout();
    }
}
