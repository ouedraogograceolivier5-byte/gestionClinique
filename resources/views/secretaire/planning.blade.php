<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reprogrammer un rendez-vous
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Résumé du RDV --}}
                <div class="mb-6 p-4 bg-gray-50 rounded-lg text-sm">
                    <p><span class="font-medium text-gray-600">Patient :</span>
                        {{ $rendezVous->patient->nom }} {{ $rendezVous->patient->prenom }}</p>
                    <p class="mt-1"><span class="font-medium text-gray-600">Médecin :</span>
                        Dr. {{ $rendezVous->medecin->user->nom }} {{ $rendezVous->medecin->user->prenom }}</p>
                    <p class="mt-1"><span class="font-medium text-gray-600">Date actuelle :</span>
                        {{ \Carbon\Carbon::parse($rendezVous->date_heure)->format('d/m/Y à H:i') }}</p>
                </div>

                <form method="POST" action="{{ route('secretaire.rendez-vous.reprogrammer.update', $rendezVous->id) }}">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="date_heure" value="Nouvelle date et heure" />
                        <x-text-input id="date_heure" name="date_heure" type="datetime-local"
                            class="block mt-1 w-full"
                            :value="old('date_heure')" required />
                        <x-input-error :messages="$errors->get('date_heure')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('secretaire.dashboard') }}"
                           class="text-sm text-gray-600 underline hover:text-gray-900">
                            Annuler
                        </a>
                        <x-primary-button>
                            Confirmer la reprogrammation
                        </x-primary-button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>