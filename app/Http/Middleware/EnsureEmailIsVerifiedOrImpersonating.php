<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Http\Request;

class EnsureEmailIsVerifiedOrImpersonating extends EnsureEmailIsVerified
{
    /**
     * Allow admins impersonating a user to bypass email verification checks.
     */
    public function handle($request, Closure $next, $redirectToRoute = null)
    {
        if ($request->session()->has('impersonator_id')) {
            return $next($request);
        }

        return parent::handle($request, $next, $redirectToRoute);
    }
}
