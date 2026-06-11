<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Ajouter cette importation
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Vérifie que l'utilisateur connecté est un administrateur.
     * Sinon retourne une erreur 403.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // CORRECTION : utiliser Auth::check() au lieu de auth()->check()
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vous devez être connecté.');
        }

        // CORRECTION : utiliser Auth::user() au lieu de auth()->user()
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        return $next($request);
    }
}
