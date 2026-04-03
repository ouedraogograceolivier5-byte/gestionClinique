<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🗂️ {{ __('Tableau de bord Secrétaire') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Flash messages --}}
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

            {{--
                Variables attendues depuis SecretaireDashboardController :

                $secretaire      → Auth::user()->secretaire (avec ->service, ->user)
                $stats = [
                    'rdv_aujourd_hui'   => int,   // RDV du service aujourd'hui
                    'rdv_en_attente'    => int,   // RDV en_attente dans le service
                    'rdv_semaine'       => int,   // RDV de la semaine dans le service
                    'total_medecins'    => int,   // médecins du service
                ]
                $rdvEnAttente    → Collection RDV en_attente du service (eager: patient.user, medecin.user)
                $rdvAujourdhui   → Collection RDV du jour du service (eager: patient.user, medecin.user)
                $medecinsService → Collection des médecins du service (eager: user)
            --}}

            {{-- Carte de bienvenue --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-center gap-4 border-b border-gray-100">
                    <div class="w-14 h-14 rounded-full bg-yellow-100 flex items-center justify-center text-2xl">
                        🗂️
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Bonjour, {{ Auth::user()->prenom ?? Auth::user()->name }} {{ Auth::user()->nom ?? '' }} 👋
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $secretaire->poste ?? 'Secrétaire médicale' }}
                            @if($secretaire->service)
                                — Service : <strong>{{ $secretaire->service->nom }}</strong>
                            @endif
                        </p>
                    </div>
                    <div class="ml-auto text-right hidden sm:block">
                        <p class="text-xs text-gray-400">Horaires</p>
                        <span class="inline-block mt-1 px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">
                            🕐 {{ $secretaire->horaire_travail ?? 'Non défini' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Statistiques du service --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-yellow-500 flex items-center gap-4">
                    <div class="text-3xl">📅</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['rdv_aujourd_hui'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Aujourd'hui</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-red-400 flex items-center gap-4">
                    <div class="text-3xl">⏳</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['rdv_en_attente'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">En attente</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-indigo-500 flex items-center gap-4">
                    <div class="text-3xl">🗓️</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['rdv_semaine'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Cette semaine</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500 flex items-center gap-4">
                    <div class="text-3xl">🩺</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_medecins'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Médecins</p>
                    </div>
                </div>

            </div>

            {{-- Actions rapides --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-base font-semibold text-gray-700 mb-4">🚀 Actions rapides</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">

                        <a href="{{ route('secretaire.rendez-vous.index') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-yellow-50 hover:bg-yellow-100 text-yellow-700 transition text-center">
                            <span class="text-2xl">📋</span>
                            <span class="text-sm font-medium">Tous les RDV du service</span>
                        </a>

                        <a href="{{ route('secretaire.rendez-vous.create') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 transition text-center">
                            <span class="text-2xl">➕</span>
                            <span class="text-sm font-medium">Créer un rendez-vous</span>
                        </a>

                        <a href="{{ route('secretaire.plannings.index') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 transition text-center">
                            <span class="text-2xl">📆</span>
                            <span class="text-sm font-medium">Plannings des médecins</span>
                        </a>

                    </div>
                    <p class="text-xs text-gray-400 mt-3">
                        💡 Vous gérez uniquement les rendez-vous et plannings du service <strong>{{ $secretaire->service->nom ?? '—' }}</strong>.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- RDV en attente --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-base font-semibold text-gray-700">⏳ RDV en attente de traitement</h4>
                            <a href="{{ route('secretaire.rendez-vous.index', ['status' => 'en_attente']) }}"
                               class="text-sm text-yellow-600 hover:underline">Voir tout →</a>
                        </div>

                        @forelse($rdvEnAttente as $rdv)
                            <div class="flex items-start gap-3 p-3 rounded-lg border border-yellow-100 bg-yellow-50 mb-3">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">
                                        🤒 {{ $rdv->patient->user->nom ?? $rdv->patient->user->name }}
                                        {{ $rdv->patient->user->prenom ?? '' }}
                                    </p>
                                    <p class="text-xs text-blue-600 font-medium">
                                        🩺 Dr {{ $rdv->medecin->user->nom ?? $rdv->medecin->user->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        📅 {{ \Carbon\Carbon::parse($rdv->date_heure)->format('d/m/Y à H:i') }}
                                    </p>
                                    <p class="text-xs text-gray-400 truncate">{{ $rdv->motif ?? '—' }}</p>
                                </div>
                                <div class="flex flex-col gap-1 flex-shrink-0">
                                    {{--
                                        Le secrétaire peut notifier ou transférer,
                                        mais c'est le médecin qui valide/refuse.
                                        Adapter selon vos règles métier.
                                    --}}
                                    <a href="{{ route('secretaire.rendez-vous.show', $rdv->id) }}"
                                       class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded hover:bg-blue-200 transition text-center">
                                        👁 Détails
                                    </a>
                                    <form method="POST" action="{{ route('secretaire.rendez-vous.annuler', $rdv->id) }}"
                                          onsubmit="return confirm('Annuler ce rendez-vous ?')">
                                        @csrf
                                        <button type="submit"
                                                class="w-full px-3 py-1 bg-red-100 text-red-700 text-xs font-medium rounded hover:bg-red-200 transition">
                                            ❌ Annuler
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 text-center py-6">Aucun rendez-vous en attente. ✅</p>
                        @endforelse
                    </div>
                </div>

                {{-- RDV du jour --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-base font-semibold text-gray-700">📅 RDV du jour</h4>
                            <span class="text-xs text-gray-400">{{ now()->format('d/m/Y') }}</span>
                        </div>

                        @forelse($rdvAujourdhui as $rdv)
                            <div class="flex items-start gap-3 p-3 rounded-lg border border-gray-100 mb-3 hover:bg-gray-50 transition">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">
                                        🤒 {{ $rdv->patient->user->nom ?? $rdv->patient->user->name }}
                                        {{ $rdv->patient->user->prenom ?? '' }}
                                    </p>
                                    <p class="text-xs text-blue-600">
                                        🩺 Dr {{ $rdv->medecin->user->nom ?? $rdv->medecin->user->name }}
                                    </p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-sm font-semibold text-yellow-600">
                                        {{ \Carbon\Carbon::parse($rdv->date_heure)->format('H:i') }}
                                    </p>
                                    @php
                                        $statusColors = [
                                            'en_attente' => 'bg-yellow-100 text-yellow-700',
                                            'valide'     => 'bg-green-100 text-green-700',
                                            'refuse'     => 'bg-red-100 text-red-700',
                                            'annule'     => 'bg-gray-100 text-gray-500',
                                            'termine'    => 'bg-indigo-100 text-indigo-700',
                                        ];
                                        $sc = $statusColors[$rdv->status] ?? 'bg-gray-100 text-gray-500';
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sc }}">
                                        {{ ucfirst(str_replace('_', ' ', $rdv->status)) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 text-center py-6">Aucun rendez-vous aujourd'hui. 🎉</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Médecins du service avec leur disponibilité --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-base font-semibold text-gray-700 mb-4">
                        🩺 Médecins du service {{ $secretaire->service->nom ?? '' }}
                    </h4>

                    @if($medecinsService->isEmpty())
                        <p class="text-sm text-gray-400 text-center py-4">Aucun médecin assigné à ce service.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($medecinsService as $medecin)
                                <div class="flex items-center gap-3 p-4 rounded-lg border border-gray-100 hover:bg-gray-50 transition">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-xl flex-shrink-0">
                                        🩺
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-800">
                                            Dr {{ $medecin->user->nom ?? $medecin->user->name }}
                                            {{ $medecin->user->prenom ?? '' }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $medecin->specialite ?? 'Généraliste' }}</p>
                                    </div>
                                    <div>
                                        @if($medecin->disponible)
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                ✅ Dispo
                                            </span>
                                        @else
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                🚫 Indispo
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>