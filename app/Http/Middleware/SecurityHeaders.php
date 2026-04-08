<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response instanceof \Illuminate\Http\Response || $response instanceof \Illuminate\Http\JsonResponse) {
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
            $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
            $response->headers->set('Cross-Origin-Resource-Policy', 'same-site');

            if ($request->isSecure()) {
                $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
            }

            $csp = (string) env('SECURITY_CSP', "default-src 'self' https: data: blob: 'unsafe-inline' 'unsafe-eval'; frame-ancestors 'self';");
            if ($csp !== '') {
                $response->headers->set('Content-Security-Policy', $csp);
            }

            $routeName = (string) optional($request->route())->getName();
            if (
                $response->getStatusCode() >= 400
                || Str::is(['dashboard.*', 'admin.*', 'orders.*', 'profile.*'], $routeName)
                || $request->is('dashboard*', 'admin*', 'orders*', 'profile*')
            ) {
                $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
            }
        }

        return $response;
    }
}
