@php
    use Coolsam\FilamentChrome\Livewire\ChromeThemeSwitcher;
    use Filament\Support\Icons\Heroicon;
    use Illuminate\Support\Js;

    $openThemeSwitcher = 'Livewire.dispatch(' . Js::from(ChromeThemeSwitcher::OPEN_EVENT) . ')';
@endphp

{{-- Opens the ChromeThemeSwitcher aside mounted at BODY_END. --}}
<x-filament::icon-button
    color="gray"
    :icon="Heroicon::OutlinedSwatch"
    icon-size="lg"
    :label="__('filament-chrome::theme-switcher.trigger')"
    :tooltip="__('filament-chrome::theme-switcher.trigger')"
    x-data="{}"
    :x-on:click="$openThemeSwitcher"
    class="fi-chrome-theme-switcher-trigger"
/>
