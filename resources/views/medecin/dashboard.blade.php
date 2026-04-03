<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🩺 {{ __('Tableau de bord Médecin') }}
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
                Variables attendues depuis le contrôleur MedecinDashboardController :

                $medecin       → Auth::user()->medecin (avec ->service, ->user)
                $stats = [
                    'rdv_aujourd_hui'   => int,
                    'rdv_en_attente'    => int,
                    'rdv_semaine'       => int,
                    'total_patients'    => int,
                ]
                $rdvAujourdhui  → Collection de RendezVous du jour (eager: patient.user)
                $rdvEnAttente   → Collection des RDV en attente de validation
                $planningCourant→ Planning de la semaine courante (nullable)
            --}}

            {{-- Carte de bienvenue --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-center gap-4 border-b border-gray-100">
                    <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center text-2xl">
                        🩺
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Bonjour, Dr {{ Auth::user()->nom ?? Auth::user()->name }} {{ Auth::user()->prenom ?? '' }} 👋
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $medecin->specialite ?? 'Médecin généraliste' }}
                            @if($medecin->service)
                                — Service : <strong>{{ $medecin->service->nom }}</strong>
                            @endif
                        </p>
                    </div>
                    <div class="ml-auto text-right hidden sm:block">
                        <p class="text-xs text-gray-400">Disponibilité</p>
                        @if($medecin->disponible)
                            <span class="inline-block mt-1 px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                ✅ Disponible
                            </span>
                        @else
                            <span class="inline-block mt-1 px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                                🚫 Indisponible
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500 flex items-center gap-4">
                    <div class="text-3xl">📅</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['rdv_aujourd_hui'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Aujourd'hui</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-yellow-500 flex items-center gap-4">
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

                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-green-500 flex items-center gap-4">
                    <div class="text-3xl">🤒</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_patients'] }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Patients suivis</p>
                    </div>
                </div>

            </div>

            {{-- Actions rapides --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-base font-semibold text-gray-700 mb-4">🚀 Actions rapides</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                        <a href="{{ route('medecin.rendez-vous.index') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 transition text-center">
                            <span class="text-2xl">📋</span>
                            <span class="text-sm font-medium">Mes rendez-vous</span>
                        </a>

                        <a href="{{ route('medecin.planning.index') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 transition text-center">
                            <span class="text-2xl">📆</span>
                            <span class="text-sm font-medium">Mon planning</span>
                        </a>

                        <a href="{{ route('medecin.patients.index') }}"
                           class="flex flex-col items-center justify-center gap-2 p-4 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 transition text-center">
                            <span class="text-2xl">🤒</span>
                            <span class="text-sm font-medium">Mes patients</span>
                        </a>

                        {{-- Toggle disponibilité --}}
                        <form method="POST" action="{{ route('medecin.disponibilite.toggle') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex flex-col items-center justify-center gap-2 p-4 rounded-lg transition text-center
                                    {{ $medecin->disponible
                                        ? 'bg-orange-50 hover:bg-orange-100 text-orange-700'
                                        : 'bg-green-50 hover:bg-green-100 text-green-700' }}">
                                <span class="text-2xl">{{ $medecin->disponible ? '🚫' : '✅' }}</span>
                                <span class="text-sm font-medium">
                                    {{ $medecin->disponible ? 'Me rendre indisponible' : 'Me rendre disponible' }}
                                </span>
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- RDV du jour --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-base font-semibold text-gray-700">📅 Rendez-vous du jour</h4>
                            <span class="text-xs text-gray-400">{{ now()->format('d/m/Y') }}</span>
                        </div>

                        @forelse($rdvAujourdhui as $rdv)
                            <div class="flex items-start gap-3 p-3 rounded-lg border border-gray-100 mb-3 hover:bg-gray-50 transition">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-lg flex-shrink-0">
                                    🤒
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $rdv->patient->user->nom ?? $rdv->patient->user->name }}
                                        {{ $rdv->patient->user->prenom ?? '' }}
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">{{ $rdv->motif ?? 'Aucun motif renseigné' }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-sm font-semibold text-blue-600">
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

                {{-- RDV en attente de validation --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-base font-semibold text-gray-700">⏳ En attente de validation</h4>
                            <a href="{{ route('medecin.rendez-vous.index', ['status' => 'en_attente']) }}"
                               class="text-sm text-indigo-600 hover:underline">Voir tout →</a>
                        </div>

                        @forelse($rdvEnAttente as $rdv)
                            <div class="flex items-start gap-3 p-3 rounded-lg border border-yellow-100 bg-yellow-50 mb-3">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $rdv->patient->user->nom ?? $rdv->patient->user->name }}
                                        {{ $rdv->patient->user->prenom ?? '' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        📅 {{ \Carbon\Carbon::parse($rdv->date_heure)->format('d/m/Y à H:i') }}
                                    </p>
                                    <p class="text-xs text-gray-400 truncate">{{ $rdv->motif ?? '—' }}</p>
                                </div>
                                <div class="flex flex-col gap-1 flex-shrink-0">
                                    <form method="POST" action="{{ route('medecin.rendez-vous.valider', $rdv->id) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded hover:bg-green-200 transition w-full">
                                            ✅ Valider
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('medecin.rendez-vous.refuser', $rdv->id) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1 bg-red-100 text-red-700 text-xs font-medium rounded hover:bg-red-200 transition w-full">
                                            ❌ Refuser
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 text-center py-6">Aucun rendez-vous en attente. ✅</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Planning de la semaine --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-base font-semibold text-gray-700">
                            📆 Planning — Semaine {{ now()->weekOfYear }}, {{ now()->year }}
                        </h4>
                        <a href="{{ route('medecin.planning.edit') }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-lg hover:bg-indigo-700 transition">
                            ✏️ Modifier mon planning
                        </a>
                    </div>

                    @if($planningCourant && !empty($planningCourant->creneaux))
                        @php
                            $jours = [
                                'lundi'    => 'Lundi',
                                'mardi'    => 'Mardi',
                                'mercredi' => 'Mercredi',
                                'jeudi'    => 'Jeudi',
                                'vendredi' => 'Vendredi',
                                'samedi'   => 'Samedi',
                            ];
                            $creneaux = is_array($planningCourant->creneaux)
                                ? $planningCourant->creneaux
                                : json_decode($planningCourant->creneaux, true);
                        @endphp
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
                            @foreach($jours as $key => $label)
                                <div class="rounded-lg border border-gray-100 p-3">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-2">{{ $label }}</p>
                                    @if(!empty($creneaux[$key]))
                                        @foreach($creneaux[$key] as $creneau)
                                            <span class="inline-block mb-1 px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded-full">
                                                {{ $creneau }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="text-xs text-gray-300">—</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-400 text-sm mb-3">Aucun planning défini pour cette semaine.</p>
                            <a href="{{ route('medecin.planning.edit') }}"
                               class="inline-flex items-center gap-1 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                                📆 Créer mon planning
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>