<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleCsp
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Allow 'unsafe-eval' for Vue/Inertia/Ziggy to work correctly.
        // Also allow 'unsafe-inline' for initial state injection.
        // Allow fonts from bunny.net as used in app.blade.php.
        $csp = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://fonts.bunny.net; style-src 'self' 'unsafe-inline' https://fonts.bunny.net; img-src 'self' data: blob:; font-src 'self' https://fonts.bunny.net; connect-src 'self'; frame-src 'self' https://www.paytr.com;";

        // remove any existing CSP header (if set by other middleware)
        $response->headers->remove('Content-Security-Policy');
        $response->headers->set('Content-Security-Policy', $csp);

        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
