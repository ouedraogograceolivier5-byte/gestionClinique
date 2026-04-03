<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ➕ Créer un utilisateur
            </h2>
            <a href="{{ route('administrateur.utilisateurs') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                ← Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                {{-- NB bien visible en haut --}}
                <div class="px-6 py-4 border-b border-yellow-200 bg-yellow-50">
                    <div class="flex items-start gap-2">
                        <span class="text-yellow-600 text-lg leading-tight">⚠️</span>
                        <p class="text-sm text-yellow-800">
                            <strong>NB :</strong> Les champs marqués d'un
                            <span class="text-red-600 font-bold text-base">*</span>
                            rouge sont <strong>obligatoires</strong> et doivent être remplis avant de soumettre le formulaire.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('administrateur.utilisateurs.store') }}" class="p-6 space-y-6">
                    @csrf

                    {{-- Erreurs --}}
                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm font-semibold text-red-700 mb-2">❌ Veuillez corriger les erreurs suivantes :</p>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- SECTION 1 : Informations générales --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">
                            📋 Informations générales
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nom <span class="text-red-600 font-bold">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 @error('name') border-red-400 @enderror"
                                    placeholder="Ex: Ouédraogo">
                                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Prénom <span class="text-red-600 font-bold">*</span>
                                </label>
                                <input type="text" name="prenom" value="{{ old('prenom') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 @error('prenom') border-red-400 @enderror"
                                    placeholder="Ex: Albert">
                                @error('prenom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Email <span class="text-red-600 font-bold">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 @error('email') border-red-400 @enderror"
                                    placeholder="exemple@email.com">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <input type="text" name="telephone" value="{{ old('telephone') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="+226 00 00 00 00">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sexe</label>
                                <select name="sexe"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Sélectionner --</option>
                                    <option value="Masculin" {{ old('sexe') === 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                    <option value="Féminin"  {{ old('sexe') === 'Féminin'  ? 'selected' : '' }}>Féminin</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Rôle <span class="text-red-600 font-bold">*</span>
                                </label>
                                <select name="role" id="role-select"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 @error('role') border-red-400 @enderror"
                                    onchange="toggleRoleFields(this.value)">
                                    <option value="">-- Sélectionner un rôle --</option>
                                    <option value="patient"        {{ old('role') === 'patient'        ? 'selected' : '' }}>🤒 Patient</option>
                                    <option value="medecin"        {{ old('role') === 'medecin'        ? 'selected' : '' }}>🩺 Médecin</option>
                                    <option value="secretaire"     {{ old('role') === 'secretaire'     ? 'selected' : '' }}>📋 Secrétaire</option>
                                    <option value="administrateur" {{ old('role') === 'administrateur' ? 'selected' : '' }}>⚙️ Administrateur</option>
                                </select>
                                @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                        </div>
                    </div>

                    {{-- SECTION 2 : Champs Patient --}}
                    <div id="fields-patient" class="hidden">
                        <h3 class="text-sm font-semibold text-green-600 uppercase tracking-wide mb-4 border-t pt-4">
                            🤒 Informations patient
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date de naissance</label>
                                <input type="date" name="date_naissance" value="{{ old('date_naissance') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Groupe sanguin</label>
                                <select name="groupe_sanguin"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g)
                                        <option value="{{ $g }}" {{ old('groupe_sanguin') === $g ? 'selected' : '' }}>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Antécédents médicaux</label>
                                <textarea name="antecedents_medicaux" rows="3"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Allergies, maladies chroniques...">{{ old('antecedents_medicaux') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 3 : Champs Médecin --}}
                    <div id="fields-medecin" class="hidden">
                        <h3 class="text-sm font-semibold text-blue-600 uppercase tracking-wide mb-4 border-t pt-4">
                            🩺 Informations médecin
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Spécialité <span class="text-red-600 font-bold">*</span>
                                </label>
                                <select name="specialite" id="specialite-select"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 @error('specialite') border-red-400 @enderror">
                                    <option value="">-- Sélectionner une spécialité --</option>
                                    @foreach($specialites as $sp)
                                        <option value="{{ $sp }}" {{ old('specialite') === $sp ? 'selected' : '' }}>
                                            {{ $sp }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('specialite')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Numéro d'ordre</label>
                                <input type="text" name="numero_ordre" value="{{ old('numero_ordre') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Ex: MED-2024-001">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bureau</label>
                                <input type="text" name="bureau" value="{{ old('bureau') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Ex: Salle 12">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tarif consultation (FCFA)</label>
                                <input type="number" name="tarif" value="{{ old('tarif') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Ex: 5000">
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 4 : Champs Secrétaire --}}
                    <div id="fields-secretaire" class="hidden">
                        <h3 class="text-sm font-semibold text-yellow-600 uppercase tracking-wide mb-4 border-t pt-4">
                            📋 Informations secrétaire
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Poste</label>
                                <input type="text" name="poste" value="{{ old('poste') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Ex: Secrétaire d'accueil">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Horaire de travail</label>
                                <input type="text" name="horaire_travail" value="{{ old('horaire_travail') }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Ex: Lun-Ven 08h-17h">
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 5 : Affectation au service (médecin + secrétaire uniquement) --}}
                    <div id="field-service" class="hidden">
                        <h3 class="text-sm font-semibold text-indigo-600 uppercase tracking-wide mb-4 border-t pt-4">
                            🏥 Affectation au service
                        </h3>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Service <span class="text-red-600 font-bold">*</span>
                            </label>
                            <select name="service_id" id="service-select"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Sélectionner un service --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- SECTION 6 : Mot de passe --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 border-t pt-4">
                            🔒 Mot de passe
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Mot de passe <span class="text-red-600 font-bold">*</span>
                                </label>
                                <input type="password" name="password"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 @error('password') border-red-400 @enderror"
                                    placeholder="Minimum 8 caractères">
                                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Confirmer le mot de passe <span class="text-red-600 font-bold">*</span>
                                </label>
                                <input type="password" name="password_confirmation"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Répéter le mot de passe">
                            </div>
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex items-center justify-end gap-6 border-t pt-4">
                        <a href="{{ route('administrateur.utilisateurs') }}"
                            style="background-color: #ef4444; color: white;"
                            class="px-6 py-2 text-sm font-semibold rounded-lg hover:opacity-90 transition">
                            ✖ Annuler
                        </a>
                        <button type="submit" style="background-color: #22c55e; color: white;"
                            class="px-6 py-2 text-sm font-semibold rounded-lg hover:opacity-90 transition">
                            ✔ Valider
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleRoleFields(role) {
            // 1. Cacher TOUTES les sections dynamiques
            document.getElementById('fields-patient').classList.add('hidden');
            document.getElementById('fields-medecin').classList.add('hidden');
            document.getElementById('fields-secretaire').classList.add('hidden');
            document.getElementById('field-service').classList.add('hidden');

            // 2. Retirer les attributs required des champs conditionnels
            document.getElementById('specialite-select').removeAttribute('required');
            document.getElementById('service-select').removeAttribute('required');

            // 3. Afficher uniquement la section correspondant au rôle choisi
            if (role === 'patient') {
                // Patient : on affiche ses champs médicaux, pas de service
                document.getElementById('fields-patient').classList.remove('hidden');

            } else if (role === 'medecin') {
                // Médecin : ses infos + affectation service (les deux obligatoires)
                document.getElementById('fields-medecin').classList.remove('hidden');
                document.getElementById('field-service').classList.remove('hidden');
                document.getElementById('specialite-select').setAttribute('required', 'required');
                document.getElementById('service-select').setAttribute('required', 'required');

            } else if (role === 'secretaire') {
                // Secrétaire : ses infos + affectation service
                document.getElementById('fields-secretaire').classList.remove('hidden');
                document.getElementById('field-service').classList.remove('hidden');
                document.getElementById('service-select').setAttribute('required', 'required');

            }
            // administrateur : aucune section supplémentaire
        }

        // Au chargement de la page, si un rôle est déjà sélectionné (après erreur de validation),
        // on réaffiche les bons champs automatiquement
        document.addEventListener('DOMContentLoaded', function () {
            const role = document.getElementById('role-select').value;
            if (role) toggleRoleFields(role);
        });
    </script>

</x-app-layout>