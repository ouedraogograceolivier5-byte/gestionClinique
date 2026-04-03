<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ✏️ Modifier le service : {{ $service->nom }}
            </h2>
            <a href="{{ route('administrateur.services.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                ← Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                <form method="POST" action="{{ route('administrateur.services.update', $service->id) }}" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm font-semibold text-red-700 mb-2">❌ Erreurs :</p>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nom du service <span class="text-red-600 font-bold">*</span>
                        </label>
                        <input type="text" name="nom" value="{{ old('nom', $service->nom) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 @error('nom') border-red-400 @enderror">
                        @error('nom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Durée de consultation (minutes)
                        </label>
                        <input type="number" name="duree_consultation" value="{{ old('duree_consultation', $service->duree_consultation) }}"
                               min="5" max="480"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="actif" id="actif" value="1"
                               class="w-4 h-4 text-indigo-600 rounded"
                               {{ old('actif', $service->actif) ? 'checked' : '' }}>
                        <label for="actif" class="text-sm font-medium text-gray-700">
                            Service actif
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-6 border-t pt-4">
                        <a href="{{ route('administrateur.services.index') }}"
                           style="background-color: #ef4444; color: white;"
                           class="px-6 py-2 text-sm font-semibold rounded-lg hover:opacity-90 transition">
                            ✖ Annuler
                        </a>
                        <button type="submit"
                                style="background-color: #22c55e; color: white;"
                                class="px-6 py-2 text-sm font-semibold rounded-lg hover:opacity-90 transition">
                            ✔ Enregistrer
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>