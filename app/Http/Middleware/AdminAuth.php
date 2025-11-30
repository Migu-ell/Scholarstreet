<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access the admin dashboard.');
        }

        // Ensure user is an admin, not a student
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('student.dashboard.index')
                ->with('error', 'You do not have permission to access the admin dashboard.');
        }

        // Prevent browser from caching pages (fixes back button after logout)
        $response = $next($request);
        
        return $response->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', '0');
    }
}
