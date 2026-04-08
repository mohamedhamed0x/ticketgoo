<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPlanLimits
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {        $tenant = tenant();

        if (!$tenant) {
            return $next($request);
        }

        // Bypass checks if they have a valid active subscription
        if ($tenant->subscription('default') && $tenant->subscription('default')->active()) {
            return $next($request);
        }

        // Example checking: If they are on a trial or need enforcing, check query limits.
        // Wait, if no active subscription, maybe they aren't allowed to create new events.
        
        // Simple generic limit for free/unpaid: e.g. Max 3 events.
        if ($request->isMethod('POST') && $request->routeIs('dashboard.events.store')) {
            $eventCount = \App\Models\Event::count();
            if ($eventCount >= 3) {
                return redirect()->back()->with('error', 'Plan limit reached. Please subscribe to standard or premium plan to create more events.');
            }
        }
        return $next($request);
    }
}
