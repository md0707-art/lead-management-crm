<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSessionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        // Check if 'admin_logged_in' session key exists
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin-login')->with('error', 'Please login first.');
        }
        return $next($request); // Proceed if session key exists
    }
}
