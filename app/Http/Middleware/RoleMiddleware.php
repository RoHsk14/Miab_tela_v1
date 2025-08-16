<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            // Non connecté
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            // Rôle incorrect → retour ou erreur
            abort(403, 'Accès refusé.');
        }

        return $next($request);
    }
}
