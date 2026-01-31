<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $routeName = optional($request->route())->getName();

        if (Auth::user()->isAdmin()) {
            if ($routeName !== 'admin_dashboard') {
                return redirect()->route('admin_dashboard');
            }

            return $next($request);
        }

        if ($routeName === 'admin_dashboard') {
            return redirect()->route('dashboard');
        }

        return $next($request);

    }
}
