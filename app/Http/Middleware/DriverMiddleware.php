<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class DriverMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('driver.login')->with('error', 'Please login to access driver area.');
        }

        // Check if user has driver role
        if (!Auth::user()->isDriver()) {
            return redirect()->route('driver.login')->with('error', 'Access denied. Driver privileges required.');
        }

        return $next($request);
    }
}
