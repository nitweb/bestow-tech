<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsActive
{
    /** Signs out an admin whose account was disabled during an open session. */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->user()?->is_active === false) {
            Auth::guard('admin')->logout();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['email' => 'This admin account is disabled.']);
        }

        return $next($request);
    }
}
