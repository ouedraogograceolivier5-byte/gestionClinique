<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🏥 Gestion des services
            </h2>
            <a href="{{ route('administrateur.services.create') }}"
               style="background-color: #22c55e; color: white;"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg hover:opacity-90 transition">
                ➕ Nouveau service
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">
                    ❌ {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wide">
                            <tr>
                                <th class="px-6 py-4">Nom du service</th>
                                <th class="px-6 py-4">Description</th>
                                <th class="px-6 py-4">Durée (min)</th>
                                <th class="px-6 py-4">Médecins</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($services as $service)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $service->nom }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ Str::limit($service->description, 60) ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $service->duree_consultation ? $service->duree_consultation . ' min' : '—' }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $service->medecins_count ?? $service->medecins()->count() }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($service->actif)
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">✅ Actif</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">🚫 Inactif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <a href="{{ route('administrateur.services.show', $service->id) }}"
                                           class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded hover:bg-blue-200 transition">
                                            👁 Voir
                                        </a>

                                        <a href="{{ route('administrateur.services.edit', $service->id) }}"
                                           class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded hover:bg-yellow-200 transition">
                                            ✏️ Modifier
                                        </a>

                                        <form method="POST" action="{{ route('administrateur.services.toggle', $service->id) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1 text-xs font-medium rounded transition
                                                    {{ $service->actif ? 'bg-orange-100 text-orange-700 hover:bg-orange-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                                {{ $service->actif ? '🚫 Désactiver' : '✅ Activer' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('administrateur.services.destroy', $service->id) }}"
                                              onsubmit="return confirm('Supprimer ce service ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-100 text-red-700 text-xs font-medium rounded hover:bg-red-200 transition">
                                                🗑 Supprimer
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                    Aucun service enregistré. <a href="{{ route('administrateur.services.create') }}" class="text-indigo-600 hover:underline">Créer le premier service →</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($services->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $services->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>