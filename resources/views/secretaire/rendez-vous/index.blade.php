<x-app-layout>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- En-tête --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Rendez-vous du service</h1>
        <a href="{{ route('secretaire.rendez-vous.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Nouveau rendez-vous
        </a>
    </div>

    {{-- Messages flash --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 border border-green-300 rounded-lg px-4 py-3 mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filtres --}}
    <form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Statut</label>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Tous les statuts</option>
                <option value="en_attente"  {{ request('status') == 'en_attente'  ? 'selected' : '' }}>En attente</option>
                <option value="valide"      {{ request('status') == 'valide'      ? 'selected' : '' }}>Validé</option>
                <option value="refuse"      {{ request('status') == 'refuse'      ? 'selected' : '' }}>Refusé</option>
                <option value="annule"      {{ request('status') == 'annule'      ? 'selected' : '' }}>Annulé</option>
                <option value="termine"     {{ request('status') == 'termine'     ? 'selected' : '' }}>Terminé</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Médecin</label>
            <select name="medecin_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Tous les médecins</option>
                @foreach($medecinsService as $medecin)
                    <option value="{{ $medecin->id }}" {{ request('medecin_id') == $medecin->id ? 'selected' : '' }}>
                        Dr. {{ $medecin->user->nom }} {{ $medecin->user->prenom }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg text-sm transition">
            Filtrer
        </button>
        <a href="{{ route('secretaire.rendez-vous.index') }}" class="text-sm text-gray-500 hover:underline self-center">
            Réinitialiser
        </a>
    </form>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Patient</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Médecin</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Date & Heure</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Motif</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Statut</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rendezVous as $rdv)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $rdv->patient->user->nom }} {{ $rdv->patient->user->prenom }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        Dr. {{ $rdv->medecin->user->nom }} {{ $rdv->medecin->user->prenom }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ \Carbon\Carbon::parse($rdv->date_heure)->format('d/m/Y à H:i') }}
                    </td>
                    <td class="px-4 py-3 text-gray-500 max-w-xs truncate">
                        {{ $rdv->motif ?? '—' }}
                    </td>
                    <td class="px-4 py-3">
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
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $badges[$rdv->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $labels[$rdv->status] ?? $rdv->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            {{-- Voir --}}
                            <a href="{{ route('secretaire.rendez-vous.show', $rdv->id) }}"
                               class="text-blue-600 hover:underline text-xs">Voir</a>

                            @if(in_array($rdv->status, ['en_attente', 'valide']))
                                {{-- Modifier --}}
                                <a href="{{ route('secretaire.rendez-vous.edit', $rdv->id) }}"
                                   class="text-yellow-600 hover:underline text-xs">Modifier</a>

                                {{-- Annuler --}}
                                <form method="POST" action="{{ route('secretaire.rendez-vous.annuler', $rdv->id) }}"
                                      onsubmit="return confirm('Confirmer l\'annulation ?')">
                                    @csrf
                                    <button type="submit" class="text-red-500 hover:underline text-xs">Annuler</button>
                                </form>
                            @endif

                            @if($rdv->status !== 'annule' && $rdv->status !== 'termine')
                                {{-- Supprimer --}}
                                <form method="POST" action="{{ route('secretaire.rendez-vous.destroy', $rdv->id) }}"
                                      onsubmit="return confirm('Supprimer définitivement ce rendez-vous ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600 text-xs">Supprimer</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                        Aucun rendez-vous trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $rendezVous->withQueryString()->links() }}
    </div>
</div>
</x-app-layout>