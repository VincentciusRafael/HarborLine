<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolution order: query param -> signed-in user's saved preference -> cookie -> browser
 * header -> app default. Any value outside id/en is ignored, never applied (spec 8.1 N9).
 */
class SetLocale
{
    private const SUPPORTED = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->resolve($request);

        app()->setLocale($locale);

        $response = $next($request);

        if ($request->query('lang') && in_array($request->query('lang'), self::SUPPORTED, true)) {
            $response->headers->setCookie(cookie('locale', $locale, 60 * 24 * 365));
        }

        return $response;
    }

    private function resolve(Request $request): string
    {
        $fromQuery = $request->query('lang');
        if (is_string($fromQuery) && in_array($fromQuery, self::SUPPORTED, true)) {
            return $fromQuery;
        }

        if ($request->user()?->locale && in_array($request->user()->locale, self::SUPPORTED, true)) {
            return $request->user()->locale;
        }

        $fromCookie = $request->cookie('locale');
        if (is_string($fromCookie) && in_array($fromCookie, self::SUPPORTED, true)) {
            return $fromCookie;
        }

        // getPreferredLanguage() falls back to its own internal default (not our app default)
        // when the request has no Accept-Language header at all, so it must only be trusted
        // when a header is actually present — otherwise a header-less request would silently
        // flip to that internal default instead of our config('app.fallback_locale').
        if ($request->headers->has('Accept-Language')) {
            $fromHeader = $request->getPreferredLanguage(self::SUPPORTED);

            if (is_string($fromHeader) && in_array($fromHeader, self::SUPPORTED, true)) {
                return $fromHeader;
            }
        }

        return $this->platformDefaultLocale();
    }

    /**
     * Falls back to config() if the settings table isn't migrated yet (fresh install, before
     * `migrate` runs) — locale resolution must never 500.
     */
    private function platformDefaultLocale(): string
    {
        try {
            $setting = \App\Models\PlatformSetting::current()->default_locale;
        } catch (\Throwable) {
            $setting = null;
        }

        $setting = in_array($setting, self::SUPPORTED, true) ? $setting : null;

        return $setting ?? config('app.fallback_locale');
    }
}
