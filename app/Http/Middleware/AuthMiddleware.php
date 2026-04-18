<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('filament.auth.auth.login');
        }
        
        $currentPanel = Filament::getCurrentPanel();

        // If the current panel is 'auth' and user is authenticated, redirect to admin panel or back
        if ($currentPanel && $currentPanel->getId() === 'auth' && Auth::check()) {
            return back();
        }
        return $next($request);
    }
}
