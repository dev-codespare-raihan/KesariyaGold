<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckIfActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is logged in AND their account is inactive (active == 0)
        if (Auth::check() && Auth::user()->active == 0) {
            
            // Log them out securely
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Kick them back to login with an error
            return redirect()->route('display_login_page')->with('notify', [
                'type' => 'error',
                'message' => 'Your account has been deactivated. Please contact support.'
            ]);
        }
        return $next($request);
    }
}
