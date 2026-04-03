<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                👥 Gestion des utilisateurs
            </h2>
            <a href="{{ route('administrateur.utilisateurs.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                ➕ Nouvel utilisateur
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- Notifications --}}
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

            {{-- Tableau --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wide">
                            <tr>
                                <th class="px-6 py-4">Utilisateur</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Téléphone</th>
                                <th class="px-6 py-4">Rôle</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4">Inscrit le</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($utilisateurs as $user)
                            <tr class="hover:bg-gray-50 transition">

                                {{-- Nom --}}
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $user->nom ?? $user->name }} {{ $user->prenom ?? '' }}
                                </td>

                                {{-- Email --}}
                                <td class="px-6 py-4 text-gray-500">{{ $user->email }}</td>

                                {{-- Téléphone --}}
                                <td class="px-6 py-4 text-gray-500">{{ $user->telephone ?? '—' }}</td>

                                {{-- Rôle --}}
                                <td class="px-6 py-4">
                                    @php
                                        $roleColors = [
                                            'administrateur' => 'bg-indigo-100 text-indigo-700',
                                            'medecin'        => 'bg-blue-100 text-blue-700',
                                            'patient'        => 'bg-green-100 text-green-700',
                                            'secretaire'     => 'bg-yellow-100 text-yellow-700',
                                        ];
                                        $couleur = $roleColors[$user->role] ?? 'bg-gray-100 text-gray-600';
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $couleur }}">
                                        {{ ucfirst($user->role ?? 'N/A') }}
                                    </span>
                                </td>

                                {{-- Statut --}}
                                <td class="px-6 py-4">
                                    @if($user->actif ?? true)
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            ✅ Actif
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            🚫 Inactif
                                        </span>
                                    @endif
                                </td>

                                {{-- Date --}}
                                <td class="px-6 py-4 text-gray-400 text-xs">
                                    {{ $user->created_at->format('d/m/Y') }}
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        {{-- Voir --}}
                                        <a href="{{ route('administrateur.utilisateurs.show', $user->id) }}"
                                           class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded hover:bg-blue-200 transition">
                                            👁 Voir
                                        </a>

                                        {{-- Modifier --}}
                                        <a href="{{ route('administrateur.utilisateurs.edit', $user->id) }}"
                                           class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded hover:bg-yellow-200 transition">
                                            ✏️ Modifier
                                        </a>

                                        {{-- Activer / Désactiver --}}
                                        @if($user->id !== Auth::id())
                                            <form method="POST" action="{{ route('administrateur.utilisateurs.toggle', $user->id) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1 text-xs font-medium rounded transition
                                                        {{ ($user->actif ?? true) ? 'bg-orange-100 text-orange-700 hover:bg-orange-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                                    {{ ($user->actif ?? true) ? '🚫 Désactiver' : '✅ Activer' }}
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Supprimer --}}
                                        @if($user->id !== Auth::id())
                                            <form method="POST" action="{{ route('administrateur.utilisateurs.destroy', $user->id) }}"
                                                  onsubmit="return confirm('Supprimer cet utilisateur définitivement ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 bg-red-100 text-red-700 text-xs font-medium rounded hover:bg-red-200 transition">
                                                    🗑 Supprimer
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                    Aucun utilisateur enregistré.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($utilisateurs->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $utilisateurs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>