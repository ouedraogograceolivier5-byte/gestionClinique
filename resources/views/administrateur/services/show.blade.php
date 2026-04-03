<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🏥 {{ $service->nom }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('administrateur.services.edit', $service->id) }}"
                   class="px-4 py-2 bg-yellow-100 text-yellow-700 text-sm font-medium rounded-lg hover:bg-yellow-200 transition">
                    ✏️ Modifier
                </a>
                <a href="{{ route('administrateur.services.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                    ← Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">✅ {{ session('success') }}</div>
            @endif

            {{-- Infos du service --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">📋 Informations</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs uppercase">Nom</p>
                        <p class="font-semibold text-gray-800">{{ $service->nom }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase">Durée consultation</p>
                        <p class="font-semibold text-gray-800">{{ $service->duree_consultation ? $service->duree_consultation . ' min' : '—' }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-400 text-xs uppercase">Description</p>
                        <p class="text-gray-700">{{ $service->description ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase">Statut</p>
                        @if($service->actif)
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">✅ Actif</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">🚫 Inactif</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Médecins du service --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">🩺 Médecins affectés ({{ $service->medecins->count() }})</h3>
                @forelse($service->medecins as $medecin)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <p class="font-medium text-gray-800">{{ $medecin->user->name }} {{ $medecin->user->prenom }}</p>
                            <p class="text-xs text-gray-400">{{ $medecin->specialite ?? '—' }}</p>
                        </div>
                        <a href="{{ route('administrateur.utilisateurs.show', $medecin->user->id) }}"
                           class="text-xs text-indigo-600 hover:underline">Voir →</a>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">Aucun médecin affecté à ce service.</p>
                @endforelse
            </div>

            {{-- Secrétaires du service --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">📋 Secrétaires affectés ({{ $service->secretaires->count() }})</h3>
                @forelse($service->secretaires as $secretaire)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <p class="font-medium text-gray-800">{{ $secretaire->user->name }} {{ $secretaire->user->prenom }}</p>
                            <p class="text-xs text-gray-400">{{ $secretaire->poste ?? '—' }}</p>
                        </div>
                        <a href="{{ route('administrateur.utilisateurs.show', $secretaire->user->id) }}"
                           class="text-xs text-indigo-600 hover:underline">Voir →</a>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">Aucun secrétaire affecté à ce service.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>