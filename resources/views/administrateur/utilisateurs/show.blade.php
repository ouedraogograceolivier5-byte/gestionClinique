<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                👁 Détail utilisateur
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('administrateur.utilisateurs.edit', $user->id) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-600 transition">
                    ✏️ Modifier
                </a>
                <a href="{{ route('administrateur.utilisateurs') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                    ← Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Notifications --}}
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg border border-green-200">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">❌ {{ session('error') }}</div>
            @endif

            {{-- Carte identité --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 flex items-center gap-4 border-b border-gray-100">
                    <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-2xl">
                        @php
                            $roleIcons = ['administrateur'=>'👨‍💼','medecin'=>'🩺','patient'=>'🤒','secretaire'=>'📋'];
                            echo $roleIcons[$user->role] ?? '👤';
                        @endphp
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ $user->nom ?? $user->name }} {{ $user->prenom ?? '' }}
                        </h3>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                    <div class="ml-auto">
                        @php
                            $roleColors = [
                                'administrateur' => 'bg-indigo-100 text-indigo-700',
                                'medecin'        => 'bg-blue-100 text-blue-700',
                                'patient'        => 'bg-green-100 text-green-700',
                                'secretaire'     => 'bg-yellow-100 text-yellow-700',
                            ];
                            $couleur = $roleColors[$user->role] ?? 'bg-gray-100 text-gray-600';
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $couleur }}">
                            {{ ucfirst($user->role ?? 'N/A') }}
                        </span>
                    </div>
                </div>

                {{-- Informations générales --}}
                <div class="p-6">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">📋 Informations générales</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-400 text-xs">Nom</p>
                            <p class="font-medium text-gray-800">{{ $user->nom ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Prénom</p>
                            <p class="font-medium text-gray-800">{{ $user->prenom ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Téléphone</p>
                            <p class="font-medium text-gray-800">{{ $user->telephone ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Sexe</p>
                            <p class="font-medium text-gray-800">{{ $user->sexe ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Adresse</p>
                            <p class="font-medium text-gray-800">{{ $user->adresse ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Inscrit le</p>
                            <p class="font-medium text-gray-800">{{ $user->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Statut</p>
                            @if($user->actif ?? true)
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">✅ Actif</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">🚫 Inactif</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Infos spécifiques Patient --}}
                @if($user->role === 'patient' && $user->patient)
                <div class="p-6 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">🤒 Dossier patient</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-400 text-xs">Date de naissance</p>
                            <p class="font-medium text-gray-800">{{ $user->patient->date_naissance ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Groupe sanguin</p>
                            <p class="font-medium text-gray-800">{{ $user->patient->groupe_sanguin ?? '—' }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-gray-400 text-xs">Antécédents médicaux</p>
                            <p class="font-medium text-gray-800">{{ $user->patient->antecedents_medicaux ?? '—' }}</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Infos spécifiques Médecin --}}
                @if($user->role === 'medecin' && $user->medecin)
                <div class="p-6 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">🩺 Informations médecin</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-400 text-xs">Spécialité</p>
                            <p class="font-medium text-gray-800">{{ $user->medecin->specialite ?? '—' }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Actions --}}
            @if($user->id !== Auth::id())
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">⚡ Actions</h4>
                <div class="flex flex-wrap gap-3">

                    {{-- Toggle actif --}}
                    <form method="POST" action="{{ route('administrateur.utilisateurs.toggle', $user->id) }}">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg transition
                                {{ ($user->actif ?? true) ? 'bg-orange-100 text-orange-700 hover:bg-orange-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                            {{ ($user->actif ?? true) ? '🚫 Désactiver le compte' : '✅ Activer le compte' }}
                        </button>
                    </form>

                    {{-- Supprimer --}}
                    <form method="POST" action="{{ route('administrateur.utilisateurs.destroy', $user->id) }}"
                          onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                            🗑 Supprimer l'utilisateur
                        </button>
                    </form>

                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>