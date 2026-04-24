<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Customer login: views/website/auth/login.blade.php
        return view('website.auth.login');
    }

    public function adminLogin(): View
    {
        // Admin login: views/auth/login.blade.php
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();
        $userRole = trim(strtolower($user->role));
        $destination = $request->input('loginDestination');

        $isAdminUser = ($userRole === 'admin');
        $isAdminRoute = ($destination === 'admin-login-form');

        // RULE: Admin sirf admin portal se login ho sakta hai
        // RULE: Customer sirf frontend se login ho sakta hai
        if ($isAdminRoute !== $isAdminUser) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $isAdminUser
                ? 'Admins are restricted to the admin portal. Use a customer account for the website.'
                : 'Access Denied! Customers cannot access the admin portal.';

            return redirect()->back()->withErrors(['email' => $message]);
        }

        // Redirect to respective dashboards
        return $isAdminUser
            ? redirect()->intended(route("admin.dashboard"))
            : redirect()->intended(route("home"));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
