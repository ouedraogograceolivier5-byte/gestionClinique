<?php

namespace App\Http\Controllers;

use App\Enums\Specialite;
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

        return view('administrateur.index', compact('utilisateurs'));
    }

    /**
     * Afficher le formulaire de création d'un utilisateur
     */
    public function create()
    {
        $specialites = Specialite::LISTE;
        $services = \App\Models\Service::where('actif', true)->orderBy('nom')->get();
        return view('administrateur.utilisateurs.create', compact('specialites', 'services'));
    }

    /**
     * Enregistrer un nouvel utilisateur
     */
    public function store(Request $request)
    {
        // Validation de base
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'prenom'    => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
            'role'      => ['required', 'in:patient,medecin,secretaire,administrateur'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'sexe'      => ['nullable', 'in:Masculin,Féminin'],
            // Spécialité obligatoire uniquement pour médecin
            'specialite' => $request->role === 'medecin'
                ? ['required', 'string', 'in:' . implode(',', Specialite::LISTE)]
                : ['nullable'],
        ]);

        // Créer l'utilisateur avec le bon rôle
        $user = User::create([
            'name'      => $request->name,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'telephone' => $request->telephone,
            'sexe'      => $request->sexe,
            'role'      => $request->role, // ← le rôle vient du formulaire, jamais forcé à 'patient'
        ]);

        // Créer le profil lié selon le rôle
        match ($request->role) {
            'patient' => $user->patient()->create([
                'date_naissance'       => $request->date_naissance,
                'groupe_sanguin'       => $request->groupe_sanguin,
                'antecedents_medicaux' => $request->antecedents_medicaux,
            ]),
            'medecin' => $user->medecin()->create([
                'service_id'    => $request->service_id,
                'specialite'    => $request->specialite,
                'numero_ordre'  => $request->numero_ordre,
                'bureau'        => $request->bureau,
                'tarif'         => $request->tarif,
            ]),

            'secretaire' => $user->secretaire()->create([
                'service_id'     => $request->service_id,
                'poste'          => $request->poste,
                'horaire_travail' => $request->horaire_travail,
            ]),
            'administrateur' => $user->administrateur()->create([
                'telephone' => $request->telephone,
                'adresse'   => $request->adresse,
            ]),
            default => null, // secretaire : pas de table séparée pour l'instant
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
        $specialites = Specialite::LISTE;
        return view('administrateur.utilisateurs.edit', compact('user', 'specialites'));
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
            'sexe'      => ['nullable', 'in:Masculin,Féminin'],
        ]);

        $user->update($request->only(['name', 'prenom', 'email', 'telephone', 'sexe', 'adresse']));

        // Mettre à jour le profil médecin si spécialité fournie
        if ($user->role === 'medecin' && $request->filled('specialite') && $user->medecin) {
            $user->medecin->update(['specialite' => $request->specialite]);
        }

        // Mettre à jour le profil secrétaire si horaire fourni
        if ($user->role === 'secretaire' && $user->secretaire) {
            $user->secretaire->update([
                'poste'           => $request->poste,
                'horaire_travail' => $request->horaire_travail,
                'service_id'      => $request->service_id,
            ]);
        }

        return redirect()->route('administrateur.utilisateurs.show', $user->id)
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy(User $user)
    {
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

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Mot de passe réinitialisé avec succès.');
    }
}
