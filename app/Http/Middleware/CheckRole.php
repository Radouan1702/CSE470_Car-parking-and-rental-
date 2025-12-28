<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access this page.');
        }

        $userRole = $request->user()->role?->name;

        if (!in_array($userRole, $roles)) {
            // If user doesn't have provider role and is trying to access provider routes
            if (in_array('provider', $roles)) {
                // Check if user has a provider account
                if (!$request->user()->provider) {
                    return redirect()->route('provider.create')
                        ->with('info', 'You need to register as a provider first to access this feature.');
                }
                
                // Check if provider is approved
                if ($request->user()->provider && !$request->user()->provider->isApproved()) {
                    return redirect()->route('dashboard')
                        ->with('warning', 'Your provider account is pending approval. Please wait for admin approval.');
                }
            }
            
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
