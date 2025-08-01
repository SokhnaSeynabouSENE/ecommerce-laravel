<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ClientMiddleware
{
    /**
     * Gère une requête entrante.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Vérifie simplement si un utilisateur est connecté.
        if (Auth::check()) {
            return $next($request);
        }

        // 2. Si personne n'est connecté, redirection vers la page de connexion.
        return redirect()->route('login')->with('info', 'Vous devez être connecté pour accéder à cette page.');
    }
}
