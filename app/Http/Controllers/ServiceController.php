<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Enums\Servicesdispo;

class ServiceController extends Controller
{
    /**
     * Liste de tous les services
     */
    public function index()
    {
        $services = Service::orderBy('created_at', 'desc')->paginate(10);
        return view('administrateur.services.index', compact('services'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $services = Servicesdispo::LISTE;
        return view('administrateur.services.create', compact('services'));
    }

    /**
     * Enregistrer un nouveau service
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'                 => ['required', 'string', 'in:' . implode(',', Servicesdispo::LISTE), 'unique:services,nom'],
            'description'         => ['nullable', 'string'],
            'duree_consultation'  => ['nullable', 'integer', 'min:5', 'max:480'],
            'actif'               => ['nullable', 'boolean'],
        ]);

        Service::create([
            'nom'                => $request->nom,
            'description'        => $request->description,
            'duree_consultation' => $request->duree_consultation,
            'actif'              => $request->boolean('actif', true),
        ]);

        return redirect()->route('administrateur.services.index')
            ->with('success', 'Service créé avec succès.');
    }

    /**
     * Afficher un service
     */
    public function show(Service $service)
    {
        $service->load(['medecins.user', 'secretaires.user']);
        return view('administrateur.services.show', compact('service'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Service $service)
    {
        $services = Servicesdispo::LISTE;
        return view('administrateur.services.edit', compact('service', 'services'));
    }

    /**
     * Mettre à jour un service
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nom'                => ['required', 'string', 'in:' . implode(',', Servicesdispo::LISTE), 'unique:services,nom'],
            'description'        => ['nullable', 'string'],
            'duree_consultation' => ['nullable', 'integer', 'min:5', 'max:480'],
        ]);

        $service->update([
            'nom'                => $request->nom,
            'description'        => $request->description,
            'duree_consultation' => $request->duree_consultation,
            'actif'              => $request->boolean('actif', true),
        ]);

        return redirect()->route('administrateur.services.index')
            ->with('success', 'Service mis à jour avec succès.');
    }

    /**
     * Activer / Désactiver un service
     */
    public function toggleActif(Service $service)
    {
        $service->update(['actif' => !$service->actif]);
        $statut = $service->actif ? 'activé' : 'désactivé';

        return back()->with('success', "Le service a été {$statut} avec succès.");
    }

    /**
     * Supprimer un service
     */
    public function destroy(Service $service)
    {
        // Vérifier si des médecins ou secrétaires y sont affectés
        if ($service->medecins()->count() > 0 || $service->secretaires()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer ce service : des utilisateurs y sont affectés.');
        }

        $service->delete();

        return redirect()->route('administrateur.services.index')
            ->with('success', 'Service supprimé avec succès.');
    }
}
