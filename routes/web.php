<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministrateurController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match($role) {
        'administrateur' => redirect()->route('administrateur.dashboard'),
        //'medecin'        => redirect()->route('medecin.dashboard'),    // quand tu l'auras
        //'secretaire'     => redirect()->route('secretaire.dashboard'),  // quand tu l'auras
        default          => view('patient.dashboard'), // patient
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('patients', PatientController::class);
});

Route::middleware(['auth'])->prefix('administrateur')->name('administrateur.')->group(function () {
    Route::get('/dashboard', [AdministrateurController::class, 'dashboard'])->name('dashboard');
    Route::get('/utilisateurs', [AdministrateurController::class, 'utilisateurs'])->name('utilisateurs');
    Route::get('/utilisateurs/create', [AdministrateurController::class, 'create'])->name('utilisateurs.create');
    Route::post('/utilisateurs', [AdministrateurController::class, 'store'])->name('utilisateurs.store');
    Route::get('/utilisateurs/{user}', [AdministrateurController::class, 'show'])->name('utilisateurs.show');
    Route::get('/utilisateurs/{user}/edit', [AdministrateurController::class, 'edit'])->name('utilisateurs.edit');
    Route::put('/utilisateurs/{user}', [AdministrateurController::class, 'update'])->name('utilisateurs.update');
    Route::delete('/utilisateurs/{user}', [AdministrateurController::class, 'destroy'])->name('utilisateurs.destroy');
    Route::post('/utilisateurs/{user}/toggle', [AdministrateurController::class, 'toggleActif'])->name('utilisateurs.toggle');
    Route::post('/utilisateurs/{user}/reset-password', [AdministrateurController::class, 'resetPassword'])->name('utilisateurs.reset-password');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
