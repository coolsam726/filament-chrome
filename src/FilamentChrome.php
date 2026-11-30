<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome;

use Filament\Facades\Filament;
use Filament\Panel;
use LogicException;
use RuntimeException;

/**
 * Resolve the FilamentChromePlugin for the current (or given) panel.
 */
final class FilamentChrome
{
    public const CONTAINER_PREFIX = 'filament-chrome.plugin.';

    public static function current(?Panel $panel = null): FilamentChromePlugin
    {
        $panel ??= Filament::getCurrentPanel();

        if ($panel === null) {
            throw new RuntimeException('No Filament panel is available to resolve Filament Chrome.');
        }

        return self::forPanel($panel);
    }

    public static function forPanel(Panel | string $panel): FilamentChromePlugin
    {
        $panelId = $panel instanceof Panel ? $panel->getId() : $panel;
        $key = self::CONTAINER_PREFIX . $panelId;

        if (app()->bound($key)) {
            return app($key);
        }

        $resolvedPanel = $panel instanceof Panel ? $panel : Filament::getPanel($panelId);
        $plugin = $resolvedPanel->getPlugin(FilamentChromePlugin::ID);

        if (! $plugin instanceof FilamentChromePlugin) {
            throw new RuntimeException(
                "Filament Chrome plugin is not registered on panel [{$panelId}].",
            );
        }

        return $plugin;
    }

    public static function bind(Panel $panel, FilamentChromePlugin $plugin): void
    {
        app()->instance(self::CONTAINER_PREFIX . $panel->getId(), $plugin);
    }

    public static function tryCurrent(?Panel $panel = null): ?FilamentChromePlugin
    {
        try {
            return self::current($panel);
        } catch (RuntimeException | LogicException) {
            return null;
        }
    }
}
