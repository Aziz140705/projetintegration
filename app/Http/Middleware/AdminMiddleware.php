<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Only allow users with role 'admin'.
     */
    public function handle(Request $request, Closure $next)
    {
        // Pas connecté → redirection vers login
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vous devez vous connecter pour accéder à cette section.');
        }

        // Connecté mais pas admin → erreur 403
        abort_if(Auth::user()->role !== 'admin', 403, 'Accès réservé aux administrateurs.');

        return $next($request);
    }
}