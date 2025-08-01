<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Gère une requête entrante.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Vérifie si l'utilisateur est connecté.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Utilise la méthode isAdmin() définie dans le modèle User.
        if (Auth::user()->isAdmin()) {
            // Si c'est un admin, on l'autorise à continuer.
            return $next($request);
        }

        // 3. Si l'utilisateur est connecté mais n'est pas admin, on le redirige.
        return redirect('/')->with('error', 'Accès non autorisé.');
    }
}
