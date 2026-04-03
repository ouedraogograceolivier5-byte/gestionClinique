<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ✏️ Modifier un utilisateur
            </h2>
            <a href="{{ route('administrateur.utilisateurs.show', $user->id) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                ← Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- NB --}}
            <div class="p-4 bg-yellow-50 border border-yellow-300 rounded-lg">
                <p class="text-sm text-yellow-800">
                    ⚠️ <strong>NB :</strong> Les champs marqués d'un <span class="text-red-500 font-bold">*</span> rouge sont <strong>obligatoires</strong> et doivent être remplis avant de soumettre le formulaire.
                </p>
            </div>

            {{-- Formulaire de modification --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <p class="text-sm text-gray-600">
                        Modification du compte de <strong>{{ $user->nom ?? $user->name }} {{ $user->prenom ?? '' }}</strong>
                    </p>
                </div>

                <form method="POST" action="{{ route('administrateur.utilisateurs.update', $user->id) }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm font-semibold text-red-700 mb-2">Erreurs :</p>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">📋 Informations générales</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-400 @enderror">
                                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prénom <span class="text-red-500">*</span></label>
                                <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('prenom') border-red-400 @enderror">
                                @error('prenom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-400 @enderror">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                                <input type="text" value="{{ ucfirst($user->role) }}" disabled
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                                <p class="text-xs text-gray-400 mt-1">Le rôle ne peut pas être modifié après la création.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sexe</label>
                                <select name="sexe"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">-- Sélectionner --</option>
                                    <option value="Masculin" {{ old('sexe', $user->sexe) === 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                    <option value="Féminin"  {{ old('sexe', $user->sexe) === 'Féminin'  ? 'selected' : '' }}>Féminin</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex items-center justify-end gap-6 border-t pt-4">
                        <a href="{{ route('administrateur.utilisateurs.show', $user->id) }}"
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

            {{-- Réinitialisation du mot de passe --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-orange-50">
                    <h4 class="text-sm font-semibold text-orange-700">🔒 Réinitialiser le mot de passe</h4>
                </div>
                <form method="POST" action="{{ route('administrateur.utilisateurs.resetPassword', $user->id) }}" class="p-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
                            <input type="password" name="password"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                   placeholder="Minimum 8 caractères">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer</label>
                            <input type="password" name="password_confirmation"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                   placeholder="Répéter le mot de passe">
                        </div>
                    </div>
                    <div class="flex justify-end gap-6">
                        <a href="{{ route('administrateur.utilisateurs.show', $user->id) }}"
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
</x-app-layout>