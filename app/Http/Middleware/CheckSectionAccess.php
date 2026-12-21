<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usage: ->middleware('section:micet')
 * Super admin (role 1) always passes. A school (role 2) needs the section
 * granted by the admin AND an unexpired access period.
 */
class CheckSectionAccess
{
    public function handle(Request $request, Closure $next, string $section): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ((int) $user->role_id === 1) {
            return $next($request);
        }

        $company = $user->company;
        $label = config("sections.$section.label", $section);

        $message = null;
        if (!$company) {
            $message = 'Your account is not linked to a school.';
        } elseif ($company->isExpired()) {
            $message = 'Your access has expired. Please contact the administrator to renew it.';
        } elseif (!$company->hasSection($section)) {
            $message = "Your school has not been granted access to {$label}.";
        }

        if ($message === null) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, $message);
        }

        return redirect()->route('school.profile')->with('access_error', $message);
    }
}
