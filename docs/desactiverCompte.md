Comment l'administrateur peut-il désactivé un compte utilisateur?

1. Créer un Middleware CheckActif
php artisan make:middleware CheckActif

2. Contenu de app/Http/Middleware/CheckActif.php par exemple:

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckActif
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->actif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte a été désactivé. Contactez un administrateur.']);
        }

        return $next($request);
    }
}

3. Option d'enregistrer le middleware dans bootstrap/app.php (Laravel 11) ou Kernel.php (Laravel 10)
3.1. Pour Laravel 10 — dans app/Http/Kernel.php, ajoute dans $middlewareAliases:

'actif' => \App\Http\Middleware\CheckActif::class,

3.2. Pour Laravel 11 — dans bootstrap/app.php :

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'actif' => \App\Http\Middleware\CheckActif::class,
    ]);
})

4. Appliquer le middleware sur toutes les routes protégées dans web.php
Route::middleware(['auth', 'actif'])->group(function () {
    // toutes tes routes ici
});

5. Ainsi, à chaque requête d'un utilisateur connecté, son statut actif est vérifié et il est déconnecté immédiatement s'il a été désactivé.