<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectBasedOnRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user && $user->role === 'client') {
            // Si l'utilisateur tente d'accéder à une route admin, redirigez-le vers client.dashboard
            if ($request->routeIs('dashboard') ||
                $request->routeIs('medicaments.*') ||
                $request->routeIs('clients.*') ||
                $request->routeIs('ventes.*') ||
                $request->routeIs('fournisseurs.*') ||
                $request->routeIs('commandes.*') ||
                $request->routeIs('reports.*') ||
                $request->routeIs('admin.*')) {
                return redirect()->route('client.dashboard');
            }
        }

        return $next($request);
    }
}