<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CompanyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // If user is an admin, allow access to all resources
        if (Auth::user()->is_admin) {
            return $next($request);
        }

        // If user doesn't belong to a company, redirect to appropriate page
        if (!Auth::user()->company_id) {
            return redirect()->route('home')->with('error', 'You are not assigned to any company. Please contact your administrator.');
        }

        // If the route has a company parameter, verify the user has access to that company
        if ($request->route('company') && $request->route('company') != Auth::user()->company_id) {
            // If user tries to access a different company's resources, deny access
            return redirect()->route('home')->with('error', 'You do not have permission to access that resource.');
        }

        return $next($request);
    }
}
