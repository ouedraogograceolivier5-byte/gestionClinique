<x-app-layout>
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('secretaire.rendez-vous.index') }}" class="text-sm text-gray-500 hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Créer un rendez-vous</h1>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <form method="POST" action="{{ route('secretaire.rendez-vous.store') }}" class="space-y-5">
            @csrf

            {{-- Patient --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                <select name="patient_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 @error('patient_id') border-red-400 @enderror">
                    <option value="">-- Sélectionner un patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->user->nom }} {{ $patient->user->prenom }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Médecin --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Médecin <span class="text-red-500">*</span></label>
                <select name="medecin_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 @error('medecin_id') border-red-400 @enderror">
                    <option value="">-- Sélectionner un médecin disponible --</option>
                    @foreach($medecinsService as $medecin)
                        <option value="{{ $medecin->id }}" {{ old('medecin_id') == $medecin->id ? 'selected' : '' }}>
                            Dr. {{ $medecin->user->nom }} {{ $medecin->user->prenom }}
                            @if($medecin->specialite) — {{ $medecin->specialite }} @endif
                        </option>
                    @endforeach
                </select>
                @error('medecin_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Date & Heure --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date et heure <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="date_heure" required
                       value="{{ old('date_heure') }}"
                       min="{{ now()->addMinutes(30)->format('Y-m-d\TH:i') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 @error('date_heure') border-red-400 @enderror">
                @error('date_heure') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Durée --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Durée (minutes)</label>
                <input type="number" name="duree" value="{{ old('duree', 30) }}" min="5" max="480"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Motif --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Motif</label>
                <input type="text" name="motif" value="{{ old('motif') }}" maxlength="500"
                       placeholder="Ex : Consultation générale, suivi post-opératoire..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Notes --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes internes</label>
                <textarea name="notes" rows="3" placeholder="Notes visibles uniquement par le personnel..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes') }}</textarea>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    Enregistrer
                </button>
                <a href="{{ route('secretaire.rendez-vous.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>