<?php

namespace App\Http\Controllers;

use App\Models\Administrateur;
use App\Models\User;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdministrateurController extends Controller
{
    /**
     * Dashboard principal de l'administrateur
     */
    public function dashboard()
    {
        $stats = [
            'total_utilisateurs' => User::count(),
            'total_medecins'     => Medecin::count(),
            'total_patients'     => Patient::count(),
            'total_services'     => Service::count(),
        ];

        return view('administrateur.dashboard', compact('stats'));
    }

    /**
     * Liste de tous les utilisateurs
     */
    public function utilisateurs()
    {
        $utilisateurs = User::with(['patient', 'medecin', 'administrateur'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('administrateur.utilisateurs.index', compact('utilisateurs'));
    }

    /**
     * Afficher le formulaire de création d'un utilisateur
     */
    public function create()
    {
        return view('administrateur.utilisateurs.create');
    }

    /**
     * Enregistrer un nouvel utilisateur
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'prenom'   => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', 'in:patient,medecin,secretaire,administrateur'],
            'telephone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name'      => $request->name,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'telephone' => $request->telephone,
            'role'      => $request->role,
        ]);

        // Créer le profil selon le rôle
        match ($request->role) {
            'patient'        => $user->patient()->create([]),
            'medecin'        => $user->medecin()->create(['specialite' => $request->specialite]),
            'administrateur' => $user->administrateur()->create([]),
            default          => null,
        };

        return redirect()->route('administrateur.utilisateurs')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Afficher un utilisateur
     */
    public function show(User $user)
    {
        $user->load(['patient', 'medecin', 'administrateur']);
        return view('administrateur.utilisateurs.show', compact('user'));
    }

    /**
     * Formulaire d'édition d'un utilisateur
     */
    public function edit(User $user)
    {
        return view('administrateur.utilisateurs.edit', compact('user'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'prenom'    => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email,' . $user->id],
            'telephone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($request->only(['name', 'prenom', 'email', 'telephone']));

        return redirect()->route('administrateur.utilisateurs')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy(User $user)
    {
        // Empêcher l'admin de se supprimer lui-même
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('administrateur.utilisateurs')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Activer / Désactiver un compte utilisateur
     */
    public function toggleActif(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update(['actif' => !$user->actif]);

        $statut = $user->actif ? 'activé' : 'désactivé';

        return back()->with('success', "Le compte a été {$statut} avec succès.");
    }

    /**
     * Réinitialiser le mot de passe d'un utilisateur
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Mot de passe réinitialisé avec succès.');
    }
}