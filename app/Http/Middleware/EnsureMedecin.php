<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class EnsureMedecin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // app/Http/Middleware/EnsureMedecin.php
    public function handle(Request $request, Closure $next)
    {
        if (Auth::user()->role !== 'medecin') {
            abort(403, 'Accès réservé aux médecins.');
        }
        return $next($request);
    }
}
