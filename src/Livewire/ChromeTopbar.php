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

        return view('filament-chrome::livewire.topbar', [
            'chromePlugin' => $plugin,
            'chromeLayout' => $layout,
            'chromeTheme' => $plugin?->getTheme(),
            'chromeShowsTopNav' => in_array($type, [
                NavigationType::App,
                NavigationType::AppInverse,
                NavigationType::Top,
            ], true),
            'chromeTopItems' => match ($type) {
                NavigationType::App => $layout->menuSecondary,
                NavigationType::AppInverse, NavigationType::Top => $layout->menuRoots,
                default => [],
            },
        ]);
    }
}
