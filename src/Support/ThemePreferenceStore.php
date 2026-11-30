<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Support;

use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use JsonException;

/**
 * Persists theme switcher preferences per panel.
 *
 * The session is the source of truth for the current visit; a long-lived cookie
 * (encrypted by the panel's `EncryptCookies` middleware) restores the choice after
 * the session expires. Reads before the session starts — e.g. while the panel boots —
 * return empty preferences so register-time config stays on the default theme.
 */
final class ThemePreferenceStore
{
    public const SESSION_KEY_PREFIX = 'filament-chrome.theme-switcher.';

    public const COOKIE_PREFIX = 'filament_chrome_theme_';

    public const COOKIE_MINUTES = 60 * 24 * 365;

    public static function load(?string $panelId): ThemePreferences
    {
        $session = self::session();

        if ($panelId === null || $session === null) {
            return new ThemePreferences;
        }

        $sessionKey = self::sessionKey($panelId);

        if ($session->has($sessionKey)) {
            return ThemePreferences::fromArray($session->get($sessionKey));
        }

        $cookie = self::request()?->cookie(self::cookieName($panelId));

        if (! is_string($cookie) || $cookie === '') {
            return new ThemePreferences;
        }

        try {
            $preferences = ThemePreferences::fromArray(json_decode($cookie, true, 4, JSON_THROW_ON_ERROR));
        } catch (JsonException) {
            return new ThemePreferences;
        }

        $session->put($sessionKey, $preferences->toArray());

        return $preferences;
    }

    public static function save(string $panelId, ThemePreferences $preferences): void
    {
        self::session()?->put(self::sessionKey($panelId), $preferences->toArray());

        Cookie::queue(
            self::cookieName($panelId),
            json_encode($preferences->toArray(), JSON_THROW_ON_ERROR),
            self::COOKIE_MINUTES,
        );
    }

    public static function forget(string $panelId): void
    {
        self::session()?->forget(self::sessionKey($panelId));

        Cookie::queue(Cookie::forget(self::cookieName($panelId)));
    }

    public static function sessionKey(string $panelId): string
    {
        return self::SESSION_KEY_PREFIX . $panelId;
    }

    public static function cookieName(string $panelId): string
    {
        return self::COOKIE_PREFIX . preg_replace('/[^A-Za-z0-9_]/', '_', $panelId);
    }

    /**
     * The request's session, or the started session store (Livewire test requests skip middleware).
     */
    private static function session(): ?Session
    {
        $request = self::request();

        if ($request?->hasSession()) {
            return $request->session();
        }

        if (! app()->bound('session.store')) {
            return null;
        }

        $store = app('session.store');

        return $store->isStarted() ? $store : null;
    }

    private static function request(): ?Request
    {
        if (! app()->bound('request')) {
            return null;
        }

        return app('request');
    }
}
