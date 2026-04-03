<?php

// ============================================================
// app/Http/Middleware/CheckRole.php
// ============================================================
// Enregistrement dans bootstrap/app.php (Laravel 11) :
//
//   ->withMiddleware(function (Middleware $middleware) {
//       $middleware->alias(['role' => \App\Http\Middleware\CheckRole::class]);
//   })
//
// OU dans app/Http/Kernel.php (Laravel 10) dans $routeMiddleware :
//   'role' => \App\Http\Middleware\CheckRole::class,
// ============================================================

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * Usage dans les routes : middleware('role:medecin') ou middleware('role:admin,secretaire')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Compte désactivé
        if (! ($user->actif ?? true)) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte a été désactivé. Contactez l\'administrateur.']);
        }

        // Vérification du rôle
        if (! in_array($user->role, $roles)) {
            abort(403, 'Accès réservé au(x) rôle(s) : ' . implode(', ', $roles) . '.');
        }

        return $next($request);
    }
}