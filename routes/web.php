<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdministrateurController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\SecretaireController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| Redirection post-login selon le rôle (Breeze redirige ici après connexion)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'administrateur' => redirect()->route('administrateur.dashboard'),
        'medecin'        => redirect()->route('medecin.dashboard'),
        'secretaire'     => redirect()->route('secretaire.dashboard'),
        'patient'        => redirect()->route('patient.dashboard'),
        default          => abort(403, 'Rôle non reconnu.'),
    };
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Routes authentifiées (tous les rôles)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Profil commun (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications (tous rôles)
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/',                          [NotificationController::class, 'index'])->name('index');
        Route::post('/{notification}/read',      [NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all',                 [NotificationController::class, 'markAllAsRead'])->name('readAll');
        Route::delete('/{notification}',         [NotificationController::class, 'destroy'])->name('destroy');
        Route::delete('/',                       [NotificationController::class, 'destroyAll'])->name('destroyAll');
        Route::get('/count',                     [NotificationController::class, 'count'])->name('count');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRATEUR
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:administrateur')
        ->prefix('administrateur')
        ->name('administrateur.')
        ->group(function () {

        Route::get('/dashboard', [AdministrateurController::class, 'dashboard'])->name('dashboard');

        // Gestion des utilisateurs
        Route::prefix('utilisateurs')->name('utilisateurs.')->group(function () {
            Route::get('/',                           [AdministrateurController::class, 'utilisateurs'])->name('index');
            Route::get('/create',                     [AdministrateurController::class, 'create'])->name('create');
            Route::post('/',                          [AdministrateurController::class, 'store'])->name('store');
            Route::get('/{user}',                     [AdministrateurController::class, 'show'])->name('show');
            Route::get('/{user}/edit',                [AdministrateurController::class, 'edit'])->name('edit');
            Route::put('/{user}',                     [AdministrateurController::class, 'update'])->name('update');
            Route::delete('/{user}',                  [AdministrateurController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/toggle',             [AdministrateurController::class, 'toggleActif'])->name('toggle');
            Route::post('/{user}/reset-password',     [AdministrateurController::class, 'resetPassword'])->name('resetPassword');
        });

        // Alias (utilisé dans certaines vues)
        Route::get('/utilisateurs-liste', [AdministrateurController::class, 'utilisateurs'])->name('utilisateurs');

        // Gestion des services
        Route::prefix('services')->name('services.')->group(function () {
            Route::get('/',                  [ServiceController::class, 'index'])->name('index');
            Route::get('/create',            [ServiceController::class, 'create'])->name('create');
            Route::post('/',                 [ServiceController::class, 'store'])->name('store');
            Route::get('/{service}',         [ServiceController::class, 'show'])->name('show');
            Route::get('/{service}/edit',    [ServiceController::class, 'edit'])->name('edit');
            Route::put('/{service}',         [ServiceController::class, 'update'])->name('update');
            Route::delete('/{service}',      [ServiceController::class, 'destroy'])->name('destroy');
            Route::post('/{service}/toggle', [ServiceController::class, 'toggleActif'])->name('toggle');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | MÉDECIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:medecin')
        ->prefix('medecin')
        ->name('medecin.')
        ->group(function () {

        Route::get('/dashboard', [MedecinController::class, 'dashboard'])->name('dashboard');

        Route::post('/disponibilite/toggle', [MedecinController::class, 'toggleDisponibilite'])->name('disponibilite.toggle');

        // Rendez-vous
        Route::prefix('rendez-vous')->name('rendez-vous.')->group(function () {
            Route::get('/',                       [MedecinController::class, 'rendezVousIndex'])->name('index');
            Route::get('/{rendezVous}',           [MedecinController::class, 'rendezVousShow'])->name('show');
            Route::post('/{rendezVous}/valider',  [MedecinController::class, 'validerRendezVous'])->name('valider');
            Route::post('/{rendezVous}/refuser',  [MedecinController::class, 'refuserRendezVous'])->name('refuser');
            Route::post('/{rendezVous}/terminer', [MedecinController::class, 'terminerRendezVous'])->name('terminer');
        });

        // Patients
        Route::prefix('patients')->name('patients.')->group(function () {
            Route::get('/',          [MedecinController::class, 'patientsIndex'])->name('index');
            Route::get('/{patient}', [MedecinController::class, 'patientsShow'])->name('show');
        });

        // Planning
        Route::prefix('planning')->name('planning.')->group(function () {
            Route::get('/',                    [PlanningController::class, 'index'])->name('index');
            Route::get('/create',              [PlanningController::class, 'create'])->name('create');
            Route::post('/',                   [PlanningController::class, 'store'])->name('store');
            Route::get('/{planning}/edit',     [PlanningController::class, 'edit'])->name('edit');
            Route::put('/{planning}',          [PlanningController::class, 'update'])->name('update');
            Route::delete('/{planning}',       [PlanningController::class, 'destroy'])->name('destroy');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | SECRÉTAIRE
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:secretaire')
        ->prefix('secretaire')
        ->name('secretaire.')
        ->group(function () {

        Route::get('/dashboard', [SecretaireController::class, 'dashboard'])->name('dashboard');

        // Rendez-vous du service
        Route::prefix('rendez-vous')->name('rendez-vous.')->group(function () {
            Route::get('/',                       [SecretaireController::class, 'rendezVousIndex'])->name('index');
            Route::get('/create',                 [SecretaireController::class, 'rendezVousCreate'])->name('create');
            Route::post('/',                      [SecretaireController::class, 'rendezVousStore'])->name('store');
            Route::get('/{rendezVous}',           [SecretaireController::class, 'rendezVousShow'])->name('show');
            Route::get('/{rendezVous}/edit',      [SecretaireController::class, 'rendezVousEdit'])->name('edit');
            Route::put('/{rendezVous}',           [SecretaireController::class, 'rendezVousUpdate'])->name('update');
            Route::post('/{rendezVous}/annuler',  [SecretaireController::class, 'annulerRendezVous'])->name('annuler');
            Route::delete('/{rendezVous}',        [SecretaireController::class, 'rendezVousDestroy'])->name('destroy');
        });

        // Plannings des médecins du service (lecture seule)
        Route::prefix('plannings')->name('plannings.')->group(function () {
            Route::get('/',            [SecretaireController::class, 'planningsIndex'])->name('index');
            Route::get('/{planning}',  [SecretaireController::class, 'planningsShow'])->name('show');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | PATIENT
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:patient')
        ->prefix('patient')
        ->name('patient.')
        ->group(function () {

        Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');

        // Profil patient
        Route::get('/profil/create',          [PatientController::class, 'create'])->name('profil.create');
        Route::post('/profil',                [PatientController::class, 'store'])->name('profil.store');
        Route::get('/profil/{patient}',       [PatientController::class, 'show'])->name('show');
        Route::get('/profil/{patient}/edit',  [PatientController::class, 'edit'])->name('edit');
        Route::put('/profil/{patient}',       [PatientController::class, 'update'])->name('update');
        Route::delete('/profil/{patient}',    [PatientController::class, 'destroy'])->name('destroy');

        // Rendez-vous du patient
        Route::prefix('rendez-vous')->name('rendez-vous.')->group(function () {
            Route::get('/',                       [RendezVousController::class, 'index'])->name('index');
            Route::get('/create',                 [RendezVousController::class, 'create'])->name('create');
            Route::post('/',                      [RendezVousController::class, 'store'])->name('store');
            Route::get('/{rendezVous}',           [RendezVousController::class, 'show'])->name('show');
            Route::post('/{rendezVous}/annuler',  [RendezVousController::class, 'annuler'])->name('annuler');
        });
    });

});

require __DIR__ . '/auth.php';