<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Raising LEGAL_VERSION shows a consent screen on the user's next request — not a forced
 * logout. The user can still read the legal pages and sign out while pending (spec 8.1 E7).
 */
class EnsureTermsAccepted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $current = config('platform.terms_version');
        $upToDate = $user->terms_version === $current;

        if ($upToDate || $request->routeIs('consent.*') || $request->routeIs('logout')) {
            return $next($request);
        }

        return redirect()->route('consent.show');
    }
}
