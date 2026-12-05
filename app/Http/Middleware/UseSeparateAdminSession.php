<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The admin panel and the storefront each get their own session cookie, so signing in or out of one
 * (which regenerates or invalidates the session and its CSRF token) never touches the other.
 * Must run before StartSession.
 */
class UseSeparateAdminSession
{
    private const SUFFIX = '_admin';

    public function handle(Request $request, Closure $next): Response
    {
        $name = preg_replace('/'.self::SUFFIX.'$/', '', config('session.cookie'));

        if ($request->is('admin', 'admin/*')) {
            $name .= self::SUFFIX;
        }

        config(['session.cookie' => $name]);

        // Long-running processes (and tests) may already hold a session store.
        foreach (app('session')->getDrivers() as $store) {
            $store->setName($name);
        }

        return $next($request);
    }
}
