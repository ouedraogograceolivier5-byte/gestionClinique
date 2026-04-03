<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\Secretaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RendezVousController extends Controller
{
    // =========================================================
    //  LISTE des RDV du patient connecté
    // =========================================================

    public function index(Request $request)
    {
        $patient = Auth::user()->patient;

        $query = RendezVous::where('patient_id', $patient->id)
            ->with('medecin.user', 'medecin.service')
            ->orderBy('date_heure', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rendezVous = $query->paginate(10);

        return view('patient.rendez-vous.index', compact('rendezVous'));
    }

    // =========================================================
    //  FORMULAIRE DE PRISE DE RDV
    // =========================================================

    public function create(Request $request)
    {
        $medecins = Medecin::where('disponible', true)
            ->with('user', 'service')
            ->when($request->filled('service_id'), fn($q) => $q->where('service_id', $request->service_id))
            ->get();

        $services = \App\Models\Service::where('actif', true)->orderBy('nom')->get();

        return view('patient.rendez-vous.create', compact('medecins', 'services'));
    }

    public function store(Request $request)
    {
        $patient = Auth::user()->patient;

        $request->validate([
            'medecin_id' => ['required', 'exists:medecins,id'],
            'date_heure' => ['required', 'date', 'after:now'],
            'motif'      => ['nullable', 'string', 'max:500'],
        ]);

        $medecin = Medecin::findOrFail($request->medecin_id);

        if (! $medecin->disponible) {
            return back()->with('error', 'Ce médecin n\'est pas disponible pour le moment.');
        }

        // Vérifier conflit de créneau
        $conflit = RendezVous::where('medecin_id', $request->medecin_id)
            ->where('date_heure', $request->date_heure)
            ->whereIn('status', ['en_attente', 'valide'])
            ->exists();

        if ($conflit) {
            return back()->with('error', 'Ce créneau est déjà pris. Veuillez en choisir un autre.');
        }

        $rdv = RendezVous::create([
            'patient_id' => $patient->id,
            'medecin_id' => $request->medecin_id,
            'date_heure' => $request->date_heure,
            'motif'      => $request->motif,
            'status'     => 'en_attente',
        ]);

        // Notifier les secrétaires du service du médecin
        $secretaires = Secretaire::where('service_id', $medecin->service_id)->with('user')->get();
        foreach ($secretaires as $secretaire) {
            $secretaire->user->notifications()->create([
                'message' => "Nouvelle demande de RDV de "
                           . Auth::user()->nom . " " . Auth::user()->prenom
                           . " pour Dr " . $medecin->user->nom
                           . " le " . Carbon::parse($rdv->date_heure)->format('d/m/Y à H:i') . ".",
                'type' => 'rdv_nouveau',
            ]);
        }

        return redirect()->route('patient.rendez-vous.index')
            ->with('success', 'Votre demande de rendez-vous a été envoyée. Vous serez notifié de la validation.');
    }

    // =========================================================
    //  DÉTAIL
    // =========================================================

    public function show(RendezVous $rendezVous)
    {
        $patient = Auth::user()->patient;

        if ($rendezVous->patient_id !== $patient->id) {
            abort(403, 'Accès non autorisé.');
        }

        $rendezVous->load('medecin.user', 'medecin.service');

        return view('patient.rendez-vous.show', compact('rendezVous'));
    }

    // =========================================================
    //  ANNULATION PAR LE PATIENT
    // =========================================================

    public function annuler(RendezVous $rendezVous)
    {
        $patient = Auth::user()->patient;

        if ($rendezVous->patient_id !== $patient->id) {
            abort(403);
        }

        if (! in_array($rendezVous->status, ['en_attente', 'valide'])) {
            return back()->with('error', 'Ce rendez-vous ne peut plus être annulé.');
        }

        $rendezVous->update(['status' => 'annule']);

        $rendezVous->medecin->user->notifications()->create([
            'message' => "Le patient " . Auth::user()->nom . " " . Auth::user()->prenom
                       . " a annulé son rendez-vous du "
                       . Carbon::parse($rendezVous->date_heure)->format('d/m/Y à H:i') . ".",
            'type' => 'rdv_annule',
        ]);

        return redirect()->route('patient.rendez-vous.index')
            ->with('success', 'Rendez-vous annulé.');
    }

    // =========================================================
    //  STUBS non utilisés côté patient
    // =========================================================

    public function edit(RendezVous $rendezVous)   { abort(404); }
    public function update(Request $request, RendezVous $rendezVous) { abort(404); }
    public function destroy(RendezVous $rendezVous) { abort(404); }
}