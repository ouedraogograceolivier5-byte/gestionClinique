<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\RendezVous;
use App\Models\Planning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MedecinController extends Controller
{
    // =========================================================
    //  DASHBOARD
    // =========================================================

    /**
     * Tableau de bord du médecin connecté.
     */
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $medecin = $user->medecin()->with('service')->firstOrFail();

        $aujourd_hui = Carbon::today();
        $finSemaine  = Carbon::now()->endOfWeek();

        $rdvAujourdhui = RendezVous::where('medecin_id', $medecin->id)
            ->whereDate('date_heure', $aujourd_hui)
            ->with('patient.user')
            ->orderBy('date_heure')
            ->get();

        $rdvEnAttente = RendezVous::where('medecin_id', $medecin->id)
            ->where('status', 'en_attente')
            ->with('patient.user')
            ->orderBy('date_heure')
            ->take(5)
            ->get();

        $planningCourant = Planning::where('medecin_id', $medecin->id)
            ->where('semaine', now()->weekOfYear)
            ->where('annee', now()->year)
            ->first();

        $stats = [
            'rdv_aujourd_hui' => RendezVous::where('medecin_id', $medecin->id)
                ->whereDate('date_heure', $aujourd_hui)
                ->count(),

            'rdv_en_attente' => RendezVous::where('medecin_id', $medecin->id)
                ->where('status', 'en_attente')
                ->count(),

            'rdv_semaine' => RendezVous::where('medecin_id', $medecin->id)
                ->whereBetween('date_heure', [Carbon::now()->startOfWeek(), $finSemaine])
                ->count(),

            'total_patients' => RendezVous::where('medecin_id', $medecin->id)
                ->distinct('patient_id')
                ->count('patient_id'),
        ];

        return view('medecin.dashboard', compact(
            'medecin',
            'stats',
            'rdvAujourdhui',
            'rdvEnAttente',
            'planningCourant'
        ));
    }

    // =========================================================
    //  RENDEZ-VOUS (vus par le médecin)
    // =========================================================

    /**
     * Liste de tous les RDV du médecin connecté.
     */
    public function rendezVousIndex(Request $request)
    {
        $medecin = Auth::user()->medecin;

        $query = RendezVous::where('medecin_id', $medecin->id)
            ->with('patient.user')
            ->orderBy('date_heure', 'desc');

        // Filtre optionnel par statut (?status=en_attente)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rendezVous = $query->paginate(15);

        return view('medecin.rendez-vous.index', compact('rendezVous'));
    }

    /**
     * Détail d'un RDV.
     */
    public function rendezVousShow(RendezVous $rendezVous)
    {
        $this->authorizeRdvMedecin($rendezVous);

        $rendezVous->load('patient.user');

        return view('medecin.rendez-vous.show', compact('rendezVous'));
    }

    /**
     * Valider un RDV en attente.
     */
    public function validerRendezVous(RendezVous $rendezVous)
    {
        $this->authorizeRdvMedecin($rendezVous);

        $rendezVous->update(['status' => 'valide']);

        // Notification au patient
        $rendezVous->patient->user->notifications()->create([
            'message' => "Votre rendez-vous du " . Carbon::parse($rendezVous->date_heure)->format('d/m/Y à H:i') . " a été validé.",
            'type'    => 'rdv_valide',
        ]);

        return back()->with('success', 'Rendez-vous validé.');
    }

    /**
     * Refuser un RDV en attente.
     */
    public function refuserRendezVous(RendezVous $rendezVous)
    {
        $this->authorizeRdvMedecin($rendezVous);

        $rendezVous->update(['status' => 'refuse']);

        // Notification au patient
        $rendezVous->patient->user->notifications()->create([
            'message' => "Votre rendez-vous du " . Carbon::parse($rendezVous->date_heure)->format('d/m/Y à H:i') . " a été refusé.",
            'type'    => 'rdv_refuse',
        ]);

        return back()->with('success', 'Rendez-vous refusé.');
    }

    /**
     * Marquer un RDV comme terminé.
     */
    public function terminerRendezVous(RendezVous $rendezVous)
    {
        $this->authorizeRdvMedecin($rendezVous);

        $rendezVous->update(['status' => 'termine']);

        return back()->with('success', 'Rendez-vous marqué comme terminé.');
    }

    // =========================================================
    //  PATIENTS DU MÉDECIN
    // =========================================================

    /**
     * Liste des patients distincts ayant eu un RDV avec ce médecin.
     */
    public function patientsIndex()
    {
        $medecin = Auth::user()->medecin;

        $patients = \App\Models\Patient::whereHas('rendezVous', function ($q) use ($medecin) {
            $q->where('medecin_id', $medecin->id);
        })->with('user')->paginate(15);

        return view('medecin.patients.index', compact('patients'));
    }

    /**
     * Fiche d'un patient (lecture seule pour le médecin).
     */
    public function patientsShow(\App\Models\Patient $patient)
    {
        $medecin = Auth::user()->medecin;

        // Vérifier que le patient a déjà eu un RDV avec ce médecin
        $aDejaConsulte = RendezVous::where('medecin_id', $medecin->id)
            ->where('patient_id', $patient->id)
            ->exists();

        if (! $aDejaConsulte) {
            abort(403, 'Ce patient ne fait pas partie de votre liste.');
        }

        $patient->load('user');
        $historique = RendezVous::where('medecin_id', $medecin->id)
            ->where('patient_id', $patient->id)
            ->orderBy('date_heure', 'desc')
            ->get();

        return view('medecin.patients.show', compact('patient', 'historique'));
    }

    // =========================================================
    //  DISPONIBILITÉ
    // =========================================================

    /**
     * Basculer la disponibilité du médecin connecté.
     */
    public function toggleDisponibilite()
    {
        $medecin = Auth::user()->medecin;
        $medecin->update(['disponible' => ! $medecin->disponible]);

        return back()->with('success', 'Disponibilité mise à jour.');
    }

    // =========================================================
    //  HELPERS PRIVÉS
    // =========================================================

    /**
     * Vérifie que le RDV appartient bien au médecin connecté.
     */
    private function authorizeRdvMedecin(RendezVous $rendezVous): void
    {
        if ($rendezVous->medecin_id !== Auth::user()->medecin->id) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }
    }
}
