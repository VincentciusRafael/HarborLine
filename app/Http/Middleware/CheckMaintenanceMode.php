<?php

namespace App\Http\Middleware;

use App\Models\PlatformSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * DB-backed toggle (standard §3.1 "Maintenance Mode"), distinct from Laravel's own file-based
 * `php artisan down` — a DB flag can be flipped from the settings UI without shell/SSH access,
 * which matters on shared hosting. Superadmin always bypasses, so they can turn it back off;
 * login/logout/legal pages stay reachable for everyone so a superadmin can still sign in.
 */
class CheckMaintenanceMode
{
    /**
     * Matched by request path, not route name — several of these routes (e.g. POST /login)
     * are intentionally unnamed, so relying on `Route::getName()` silently misses them.
     */
    private const ALWAYS_ALLOWED_PATHS = ['login', 'logout', 'forgot-password', 'reset-password*', 'terms', 'privacy', 'sla'];

    public function handle(Request $request, Closure $next): Response
    {
        $setting = PlatformSetting::current();

        if (! $setting->maintenance_mode) {
            return $next($request);
        }

        if ($request->user()?->hasRole('superadmin')) {
            return $next($request);
        }

        if ($request->is(...self::ALWAYS_ALLOWED_PATHS)) {
            return $next($request);
        }

        return response()->view('errors.503', ['message' => $setting->maintenance_message], 503);
    }
}
