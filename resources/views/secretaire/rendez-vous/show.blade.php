<x-app-layout>
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('secretaire.rendez-vous.index') }}" class="text-sm text-gray-500 hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Détail du rendez-vous</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 border border-green-300 rounded-lg px-4 py-3 mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 space-y-4">

        {{-- Statut --}}
        @php
            $badges = [
                'en_attente' => 'bg-yellow-100 text-yellow-800',
                'valide'     => 'bg-green-100 text-green-800',
                'refuse'     => 'bg-red-100 text-red-800',
                'annule'     => 'bg-gray-200 text-gray-600',
                'termine'    => 'bg-blue-100 text-blue-800',
            ];
            $labels = [
                'en_attente' => 'En attente',
                'valide'     => 'Validé',
                'refuse'     => 'Refusé',
                'annule'     => 'Annulé',
                'termine'    => 'Terminé',
            ];
        @endphp
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium text-gray-500">Statut</span>
            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $badges[$rendezVous->status] ?? '' }}">
                {{ $labels[$rendezVous->status] ?? $rendezVous->status }}
            </span>
        </div>

        <hr>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500 font-medium">Patient</p>
                <p class="text-gray-800">{{ $rendezVous->patient->user->nom }} {{ $rendezVous->patient->user->prenom }}</p>
                <p class="text-gray-400 text-xs">{{ $rendezVous->patient->user->telephone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Médecin</p>
                <p class="text-gray-800">Dr. {{ $rendezVous->medecin->user->nom }} {{ $rendezVous->medecin->user->prenom }}</p>
                <p class="text-gray-400 text-xs">{{ $rendezVous->medecin->specialite ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Date & Heure</p>
                <p class="text-gray-800">{{ \Carbon\Carbon::parse($rendezVous->date_heure)->format('d/m/Y à H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500 font-medium">Durée</p>
                <p class="text-gray-800">{{ $rendezVous->duree ? $rendezVous->duree . ' min' : '—' }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-gray-500 font-medium">Motif</p>
                <p class="text-gray-800">{{ $rendezVous->motif ?? '—' }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-gray-500 font-medium">Notes internes</p>
                <p class="text-gray-800">{{ $rendezVous->notes ?? '—' }}</p>
            </div>
        </div>

        {{-- Actions --}}
        @if(in_array($rendezVous->status, ['en_attente', 'valide']))
        <hr>
        <div class="flex gap-3 flex-wrap pt-2">
            <a href="{{ route('secretaire.rendez-vous.edit', $rendezVous->id) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm transition">
                Modifier / Reprogrammer
            </a>

            <form method="POST" action="{{ route('secretaire.rendez-vous.annuler', $rendezVous->id) }}"
                  onsubmit="return confirm('Confirmer l\'annulation de ce rendez-vous ?')">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
                    Annuler le rendez-vous
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
<x-app-layout>