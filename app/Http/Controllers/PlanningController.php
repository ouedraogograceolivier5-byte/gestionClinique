<?php

namespace App\Http\Controllers;

use App\Models\Planning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanningController extends Controller
{
    /**
     * Afficher les disponibilités du médecin connecté
     */
    public function index()
    {
        $medecin = Auth::user()->medecin;
        $plannings = Planning::where('medecin_id', $medecin->id)
            ->orderBy('annee', 'desc')
            ->orderBy('semaine', 'desc')
            ->paginate(10);

        return view('medecin.planning.index', compact('plannings'));
    }

    /**
     * Formulaire d'ajout de disponibilité
     */
    public function create()
    {
        return view('medecin.planning.create');
    }

    /**
     * Enregistrer une disponibilité
     */
    public function store(Request $request)
    {
        $request->validate([
            'semaine'  => ['required', 'integer', 'min:1', 'max:53'],
            'annee'    => ['required', 'integer', 'min:2024'],
            'creneaux' => ['required', 'array', 'min:1'],
        ]);

        $medecin = Auth::user()->medecin;

        // Vérifier si un planning existe déjà pour cette semaine
        $existing = Planning::where('medecin_id', $medecin->id)
            ->where('semaine', $request->semaine)
            ->where('annee', $request->annee)
            ->first();

        if ($existing) {
            return back()->with('error', 'Un planning existe déjà pour cette semaine. Modifiez-le.');
        }

        Planning::create([
            'medecin_id' => $medecin->id,
            'semaine'    => $request->semaine,
            'annee'      => $request->annee,
            'creneaux'   => $request->creneaux,
        ]);

        return redirect()->route('medecin.planning.index')
            ->with('success', 'Disponibilités ajoutées avec succès.');
    }

    /**
     * Modifier une disponibilité
     */
    public function edit(Planning $planning)
    {
        // Un médecin ne peut modifier que son propre planning
        if ($planning->medecin_id !== Auth::user()->medecin->id) {
            abort(403, 'Ce planning ne vous appartient pas.');
        }

        return view('medecin.planning.edit', compact('planning'));
    }

    /**
     * Mettre à jour une disponibilité
     */
    public function update(Request $request, Planning $planning)
    {
        if ($planning->medecin_id !== Auth::user()->medecin->id) {
            abort(403);
        }

        $request->validate([
            'creneaux' => ['required', 'array', 'min:1'],
        ]);

        $planning->update(['creneaux' => $request->creneaux]);

        return redirect()->route('medecin.planning.index')
            ->with('success', 'Planning mis à jour.');
    }

    /**
     * Supprimer une disponibilité
     */
    public function destroy(Planning $planning)
    {
        if ($planning->medecin_id !== Auth::user()->medecin->id) {
            abort(403);
        }

        $planning->delete();

        return redirect()->route('medecin.planning.index')
            ->with('success', 'Disponibilité supprimée.');
    }
}
