<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    /**
     * Lister tous les patients (réservé à l'administrateur et secrétaire)
     */
    public function index()
    {
        $patients = Patient::with('user')->paginate(10);
        return view('patient.index', compact('patients'));
    }

    /**
     * Afficher le formulaire de complétion du profil patient
     */
    public function create()
    {
        return view('patient.create');
    }

    /**
     * Enregistrer le profil patient
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'                  => ['required', 'string', 'max:255'],
            'prenom'               => ['required', 'string', 'max:255'],
            'sexe'                 => ['required', 'in:Masculin,Féminin'],
            'date_naissance'       => ['required', 'date', 'before:today'],
            'telephone'            => ['required', 'string', 'max:20'],
            'adresse'              => ['nullable', 'string', 'max:255'],
            'groupe_sanguin'       => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'antecedents_medicaux' => ['nullable', 'string'],
        ]);

        Patient::create([
            'user_id'              => Auth::id(),
            'nom'                  => $request->nom,
            'prenom'               => $request->prenom,
            'sexe'                 => $request->sexe,
            'date_naissance'       => $request->date_naissance,
            'telephone'            => $request->telephone,
            'adresse'              => $request->adresse,
            'groupe_sanguin'       => $request->groupe_sanguin,
            'antecedents_medicaux' => $request->antecedents_medicaux,
        ]);

        return redirect()->route('patient.dashboard')
                         ->with('success', 'Profil complété avec succès !');
    }

    /**
     * Afficher le profil d'un patient
     */
    public function show(Patient $patient)
    {
        // Un patient ne peut voir que son propre profil
        if (Auth::id() !== $patient->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        return view('patient.show', compact('patient'));
    }

    /**
     * Afficher le formulaire de modification du profil
     */
    public function edit(Patient $patient)
    {
        // Un patient ne peut modifier que son propre profil
        if (Auth::id() !== $patient->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        return view('patient.edit', compact('patient'));
    }

    /**
     * Mettre à jour le profil patient
     */
    public function update(Request $request, Patient $patient)
    {
        // Un patient ne peut modifier que son propre profil
        if (Auth::id() !== $patient->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'nom'                  => ['required', 'string', 'max:255'],
            'prenom'               => ['required', 'string', 'max:255'],
            'sexe'                 => ['required', 'in:Masculin,Féminin'],
            'date_naissance'       => ['required', 'date', 'before:today'],
            'telephone'            => ['required', 'string', 'max:20'],
            'adresse'              => ['nullable', 'string', 'max:255'],
            'groupe_sanguin'       => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'antecedents_medicaux' => ['nullable', 'string'],
        ]);

        $patient->update($request->only([
            'nom',
            'prenom',
            'sexe',
            'date_naissance',
            'telephone',
            'adresse',
            'groupe_sanguin',
            'antecedents_medicaux',
        ]));

        return redirect()->route('patient.show', $patient->id)
                         ->with('success', 'Profil mis à jour avec succès !');
    }

    /**
     * Supprimer le compte patient
     */
    public function destroy(Patient $patient)
    {
        // Un patient ne peut supprimer que son propre compte
        if (Auth::id() !== $patient->user_id) {
            abort(403, 'Accès non autorisé.');
        }

        // Supprimer aussi le user lié
        $patient->user->delete();
        $patient->delete();

        return redirect()->route('login')
                         ->with('success', 'Compte supprimé avec succès.');
    }
}