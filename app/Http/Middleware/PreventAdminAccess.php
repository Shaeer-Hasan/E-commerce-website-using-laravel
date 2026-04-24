<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Agar user logged in hai AUR admin hai, toh usay dashboard bhej do
        if (auth()->check() && trim(strtolower(auth()->user()->role)) === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Admins ko website access karne ki ijazat nahi hai.');
        }

        return $next($request);
    }
}
