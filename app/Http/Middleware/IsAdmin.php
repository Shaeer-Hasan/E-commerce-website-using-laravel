<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Added trim/strtolower to match your login logic consistency
        if (Auth::check() && trim(strtolower(Auth::user()->role)) === 'admin') {
            return $next($request);
        }

        return redirect('/')->with('error', 'You do not have admin access.');
    }
}
