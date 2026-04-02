<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier mon profil
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('patients.update', $patient->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Nom --}}
                        <div>
                            <x-input-label for="nom" value="Nom" />
                            <x-text-input id="nom" name="nom" type="text"
                                class="block mt-1 w-full"
                                :value="old('nom', $patient->nom)" required />
                            <x-input-error :messages="$errors->get('nom')" class="mt-2" />
                        </div>

                        {{-- Prénom --}}
                        <div>
                            <x-input-label for="prenom" value="Prénom" />
                            <x-text-input id="prenom" name="prenom" type="text"
                                class="block mt-1 w-full"
                                :value="old('prenom', $patient->prenom)" required />
                            <x-input-error :messages="$errors->get('prenom')" class="mt-2" />
                        </div>

                        {{-- Sexe --}}
                        <div>
                            <x-input-label for="sexe" value="Sexe" />
                            <select id="sexe" name="sexe"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Masculin" {{ $patient->sexe == 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                <option value="Féminin" {{ $patient->sexe == 'Féminin' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            <x-input-error :messages="$errors->get('sexe')" class="mt-2" />
                        </div>

                        {{-- Date de naissance --}}
                        <div>
                            <x-input-label for="date_naissance" value="Date de naissance" />
                            <x-text-input id="date_naissance" name="date_naissance" type="date"
                                class="block mt-1 w-full"
                                :value="old('date_naissance', $patient->date_naissance)" required />
                            <x-input-error :messages="$errors->get('date_naissance')" class="mt-2" />
                        </div>

                        {{-- Téléphone --}}
                        <div>
                            <x-input-label for="telephone" value="Téléphone" />
                            <x-text-input id="telephone" name="telephone" type="text"
                                class="block mt-1 w-full"
                                :value="old('telephone', $patient->telephone)" required />
                            <x-input-error :messages="$errors->get('telephone')" class="mt-2" />
                        </div>

                        {{-- Groupe sanguin --}}
                        <div>
                            <x-input-label for="groupe_sanguin" value="Groupe sanguin" />
                            <select id="groupe_sanguin" name="groupe_sanguin"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- Choisir --</option>
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $groupe)
                                    <option value="{{ $groupe }}"
                                        {{ $patient->groupe_sanguin == $groupe ? 'selected' : '' }}>
                                        {{ $groupe }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('groupe_sanguin')" class="mt-2" />
                        </div>

                        {{-- Adresse --}}
                        <div class="md:col-span-2">
                            <x-input-label for="adresse" value="Adresse" />
                            <x-text-input id="adresse" name="adresse" type="text"
                                class="block mt-1 w-full"
                                :value="old('adresse', $patient->adresse)" />
                            <x-input-error :messages="$errors->get('adresse')" class="mt-2" />
                        </div>

                        {{-- Antécédents médicaux --}}
                        <div class="md:col-span-2">
                            <x-input-label for="antecedents_medicaux" value="Antécédents médicaux" />
                            <textarea id="antecedents_medicaux" name="antecedents_medicaux"
                                rows="4"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('antecedents_medicaux', $patient->antecedents_medicaux) }}</textarea>
                            <x-input-error :messages="$errors->get('antecedents_medicaux')" class="mt-2" />
                        </div>

                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('patients.show', $patient->id) }}"
                           class="text-sm text-gray-600 underline hover:text-gray-900">
                            Annuler
                        </a>
                        <x-primary-button>
                            Mettre à jour
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>