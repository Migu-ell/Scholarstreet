<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request to ensure user is an authenticated student.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access the student portal.');
        }

        if (!$request->user()->isStudent()) {
            abort(403, 'This page is for students only.');
        }

        // Prevent browser from caching pages (fixes back button after logout)
        $response = $next($request);
        
        return $response->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', '0');
    }
}
