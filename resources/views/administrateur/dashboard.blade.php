<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ⚙️ {{ __('Espace Administrateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Notifications flash --}}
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

            {{-- Carte de bienvenue --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-center gap-4 border-b border-gray-100">
                    <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center text-2xl">
                        👨‍💼
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Bienvenue, {{ Auth::user()->name }} 👋
                        </h3>
                        <p class="text-sm text-gray-500">
                            Tableau de bord administrateur — Gestion de la clinique
                        </p>
                    </div>
                    <div class="ml-auto text-right hidden sm:block">
                        <p class="text-xs text-gray-400">Connecté en tant que</p>
                        <span class="inline-block mt-1 px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-semibold rounded-full">
                            Administrateur
                        </span>
                    </div>
                </div>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-indigo-500 flex items-center gap-4">
                    <div class="text-3xl">👥</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_utilisateurs'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Utilisateurs</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500 flex items-center gap-4">
                    <div class="text-3xl">🩺</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_medecins'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Médecins</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-green-500 flex items-center gap-4">
                    <div class="text-3xl">🤒</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_patients'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Patients</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-yellow-500 flex items-center gap-4">
                    <div class="text-3xl">🏥</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_services'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Services</p>
                    </div>
                </div>

            </div>

            {{-- Actions rapides --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-base font-semibold text-gray-700 mb-4">🚀 Actions rapides</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                        <a href="{{ route('administrateur.utilisateurs') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 transition text-center">
                            <span class="text-2xl">👥</span>
                            <span class="text-sm font-medium">Gérer les utilisateurs</span>
                        </a>

                        <a href="{{ route('administrateur.utilisateurs.create') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 transition text-center">
                            <span class="text-2xl">➕</span>
                            <span class="text-sm font-medium">Nouvel utilisateur</span>
                        </a>

                        <a href="#"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 transition text-center">
                            <span class="text-2xl">🏥</span>
                            <span class="text-sm font-medium">Gérer les services</span>
                        </a>

                        <a href="#"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-yellow-50 hover:bg-yellow-100 text-yellow-700 transition text-center">
                            <span class="text-2xl">📅</span>
                            <span class="text-sm font-medium">Voir les rendez-vous</span>
                        </a>

                    </div>
                </div>
            </div>

            {{-- Liste des derniers utilisateurs --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-base font-semibold text-gray-700">🕐 Derniers utilisateurs inscrits</h4>
                        <a href="{{ route('administrateur.utilisateurs') }}"
                           class="text-sm text-indigo-600 hover:underline">
                            Voir tout →
                        </a>
                    </div>

                    @php
                        $derniers = \App\Models\User::orderBy('created_at', 'desc')->take(5)->get();
                    @endphp

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead>
                                <tr class="border-b border-gray-100 text-gray-500 text-xs uppercase">
                                    <th class="pb-3 pr-4">Nom</th>
                                    <th class="pb-3 pr-4">Email</th>
                                    <th class="pb-3 pr-4">Rôle</th>
                                    <th class="pb-3 pr-4">Statut</th>
                                    <th class="pb-3">Inscrit le</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($derniers as $user)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-3 pr-4 font-medium text-gray-800">
                                            {{ $user->name }}
                                        </td>
                                        <td class="py-3 pr-4 text-gray-500">{{ $user->email }}</td>
                                        <td class="py-3 pr-4">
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
                                        <td class="py-3 pr-4">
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
                                        <td class="py-3 text-gray-400 text-xs">
                                            {{ $user->created_at->format('d/m/Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-gray-400">
                                            Aucun utilisateur enregistré.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>