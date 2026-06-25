<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if (! Auth::user()->isStaff()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('error', 'Access denied. Staff area only.');
            }

            return redirect()->route('dashboard')->with('error', 'Access denied. Staff privileges required.');
        }

        return $next($request);
    }
}
