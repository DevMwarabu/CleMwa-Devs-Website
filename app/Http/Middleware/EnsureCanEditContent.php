<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Everyone signed in may read the site's content in the admin; only admins and editors may change it.
 */
class EnsureCanEditContent
{
    public const ROLES = ['Super Admin', 'Administrator', 'admin', 'editor'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethodSafe() && ! $request->user()?->hasAnyRole(self::ROLES)) {
            abort(403, 'Your role can view this but not change it.');
        }

        return $next($request);
    }
}
