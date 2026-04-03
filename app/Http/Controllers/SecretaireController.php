<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\Planning;
use App\Models\RendezVous;
use App\Models\Secretaire;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SecretaireController extends Controller
{
    // =========================================================
    //  DASHBOARD
    // =========================================================

    /**
     * Tableau de bord de la secrétaire connectée.
     * Périmètre : uniquement les données du service auquel elle est affectée.
     */
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $secretaire = $user->secretaire()->with('service')->firstOrFail();
        $serviceId  = $secretaire->service_id;

        // Médecins du même service
        $medecinsService = Medecin::where('service_id', $serviceId)
            ->with('user')
            ->get();

        $medecinIds  = $medecinsService->pluck('id');
        $aujourd_hui = Carbon::today();
        $finSemaine  = Carbon::now()->endOfWeek();

        $rdvAujourdhui = RendezVous::whereIn('medecin_id', $medecinIds)
            ->whereDate('date_heure', $aujourd_hui)
            ->with('patient.user', 'medecin.user')
            ->orderBy('date_heure')
            ->get();

        $rdvEnAttente = RendezVous::whereIn('medecin_id', $medecinIds)
            ->where('status', 'en_attente')
            ->with('patient.user', 'medecin.user')
            ->orderBy('date_heure')
            ->take(5)
            ->get();

        $stats = [
            'rdv_aujourd_hui' => RendezVous::whereIn('medecin_id', $medecinIds)
                ->whereDate('date_heure', $aujourd_hui)
                ->count(),

            'rdv_en_attente' => RendezVous::whereIn('medecin_id', $medecinIds)
                ->where('status', 'en_attente')
                ->count(),

            'rdv_semaine' => RendezVous::whereIn('medecin_id', $medecinIds)
                ->whereBetween('date_heure', [Carbon::now()->startOfWeek(), $finSemaine])
                ->count(),

            'total_medecins' => $medecinsService->count(),
        ];

        return view('secretaire.dashboard', compact(
            'secretaire',
            'stats',
            'rdvAujourdhui',
            'rdvEnAttente',
            'medecinsService'
        ));
    }

    // =========================================================
    //  RENDEZ-VOUS (gérés par la secrétaire)
    // =========================================================

    /**
     * Liste de tous les RDV du service de la secrétaire.
     */
    public function rendezVousIndex(Request $request)
    {
        $medecinIds = $this->medecinIdsDeMonService();

        $query = RendezVous::whereIn('medecin_id', $medecinIds)
            ->with('patient.user', 'medecin.user')
            ->orderBy('date_heure', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par médecin du service
        if ($request->filled('medecin_id') && $medecinIds->contains($request->medecin_id)) {
            $query->where('medecin_id', $request->medecin_id);
        }

        $rendezVous      = $query->paginate(15);
        $medecinsService = Medecin::whereIn('id', $medecinIds)->with('user')->get();

        return view('secretaire.rendez-vous.index', compact('rendezVous', 'medecinsService'));
    }

    /**
     * Formulaire de création d'un RDV (la secrétaire prend RDV pour un patient).
     */
    public function rendezVousCreate()
    {
        $medecinIds      = $this->medecinIdsDeMonService();
        $medecinsService = Medecin::whereIn('id', $medecinIds)
            ->where('disponible', true)
            ->with('user')
            ->get();

        $patients = Patient::with('user')->orderBy('id')->get();

        return view('secretaire.rendez-vous.create', compact('medecinsService', 'patients'));
    }

    /**
     * Enregistrer un nouveau RDV créé par la secrétaire.
     */
    public function rendezVousStore(Request $request)
    {
        $medecinIds = $this->medecinIdsDeMonService();

        $request->validate([
            'patient_id'  => ['required', 'exists:patients,id'],
            'medecin_id'  => ['required', 'in:' . $medecinIds->implode(',')],
            'date_heure'  => ['required', 'date', 'after:now'],
            'duree'       => ['nullable', 'integer', 'min:5', 'max:480'],
            'motif'       => ['nullable', 'string', 'max:500'],
            'notes'       => ['nullable', 'string'],
        ]);

        $rdv = RendezVous::create([
            'patient_id' => $request->patient_id,
            'medecin_id' => $request->medecin_id,
            'date_heure' => $request->date_heure,
            'duree'      => $request->duree,
            'motif'      => $request->motif,
            'notes'      => $request->notes,
            'status'     => 'en_attente',
        ]);

        // Notifier le patient
        $rdv->patient->user->notifications()->create([
            'message' => "Un rendez-vous a été pris pour vous le " . Carbon::parse($rdv->date_heure)->format('d/m/Y à H:i') . ".",
            'type'    => 'rdv_cree',
        ]);

        return redirect()->route('secretaire.rendez-vous.index')
            ->with('success', 'Rendez-vous créé avec succès.');
    }

    /**
     * Détail d'un RDV.
     */
    public function rendezVousShow(RendezVous $rendezVous)
    {
        $this->authorizeRdvSecretaire($rendezVous);

        $rendezVous->load('patient.user', 'medecin.user');

        return view('secretaire.rendez-vous.show', compact('rendezVous'));
    }

    /**
     * Formulaire de modification d'un RDV.
     */
    public function rendezVousEdit(RendezVous $rendezVous)
    {
        $this->authorizeRdvSecretaire($rendezVous);

        $medecinIds      = $this->medecinIdsDeMonService();
        $medecinsService = Medecin::whereIn('id', $medecinIds)->with('user')->get();
        $patients        = Patient::with('user')->get();

        return view('secretaire.rendez-vous.edit', compact('rendezVous', 'medecinsService', 'patients'));
    }

    /**
     * Mettre à jour un RDV (reprogrammation, changement de médecin dans le service…).
     */
    public function rendezVousUpdate(Request $request, RendezVous $rendezVous)
    {
        $this->authorizeRdvSecretaire($rendezVous);

        $medecinIds = $this->medecinIdsDeMonService();

        $request->validate([
            'medecin_id' => ['required', 'in:' . $medecinIds->implode(',')],
            'date_heure' => ['required', 'date', 'after:now'],
            'duree'      => ['nullable', 'integer', 'min:5', 'max:480'],
            'motif'      => ['nullable', 'string', 'max:500'],
            'notes'      => ['nullable', 'string'],
        ]);

        $rendezVous->update($request->only(['medecin_id', 'date_heure', 'duree', 'motif', 'notes']));

        return redirect()->route('secretaire.rendez-vous.show', $rendezVous->id)
            ->with('success', 'Rendez-vous mis à jour.');
    }

    /**
     * Annuler un RDV.
     */
    public function annulerRendezVous(RendezVous $rendezVous)
    {
        $this->authorizeRdvSecretaire($rendezVous);

        $rendezVous->update(['status' => 'annule']);

        // Notifier le patient et le médecin
        $rendezVous->patient->user->notifications()->create([
            'message' => "Votre rendez-vous du " . Carbon::parse($rendezVous->date_heure)->format('d/m/Y à H:i') . " a été annulé.",
            'type'    => 'rdv_annule',
        ]);

        return back()->with('success', 'Rendez-vous annulé.');
    }

    /**
     * Supprimer définitivement un RDV (rare, à sécuriser côté route/middleware).
     */
    public function rendezVousDestroy(RendezVous $rendezVous)
    {
        $this->authorizeRdvSecretaire($rendezVous);

        $rendezVous->delete();

        return redirect()->route('secretaire.rendez-vous.index')
            ->with('success', 'Rendez-vous supprimé.');
    }

    // =========================================================
    //  PLANNINGS (consultation des plannings des médecins du service)
    // =========================================================

    /**
     * Liste des plannings des médecins du service.
     */
    public function planningsIndex()
    {
        $medecinIds = $this->medecinIdsDeMonService();

        $plannings = Planning::whereIn('medecin_id', $medecinIds)
            ->with('medecin.user')
            ->orderBy('annee', 'desc')
            ->orderBy('semaine', 'desc')
            ->paginate(20);

        return view('secretaire.plannings.index', compact('plannings'));
    }

    /**
     * Détail du planning d'un médecin du service pour une semaine donnée.
     */
    public function planningsShow(Planning $planning)
    {
        $medecinIds = $this->medecinIdsDeMonService();

        if (! $medecinIds->contains($planning->medecin_id)) {
            abort(403, 'Ce planning ne fait pas partie de votre service.');
        }

        $planning->load('medecin.user');

        return view('secretaire.plannings.show', compact('planning'));
    }

    // =========================================================
    //  HELPERS PRIVÉS
    // =========================================================

    /**
     * Retourne la collection des IDs des médecins du service de la secrétaire connectée.
     */
    private function medecinIdsDeMonService(): \Illuminate\Support\Collection
    {
        $serviceId = Auth::user()->secretaire->service_id;

        return Medecin::where('service_id', $serviceId)->pluck('id');
    }

    /**
     * Vérifie que le RDV est bien dans le périmètre du service de la secrétaire.
     */
    private function authorizeRdvSecretaire(RendezVous $rendezVous): void
    {
        $medecinIds = $this->medecinIdsDeMonService();

        if (! $medecinIds->contains($rendezVous->medecin_id)) {
            abort(403, 'Ce rendez-vous ne fait pas partie de votre service.');
        }
    }
}
