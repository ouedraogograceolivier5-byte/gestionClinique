<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des patients
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-6 py-3">Nom complet</th>
                            <th class="px-6 py-3">Téléphone</th>
                            <th class="px-6 py-3">Sexe</th>
                            <th class="px-6 py-3">Groupe sanguin</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patients as $patient)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $patient->nom }} {{ $patient->prenom }}</td>
                            <td class="px-6 py-4">{{ $patient->telephone }}</td>
                            <td class="px-6 py-4">{{ $patient->sexe }}</td>
                            <td class="px-6 py-4">{{ $patient->groupe_sanguin ?? '—' }}</td>
                            <td class="px-6 py-4 flex gap-2">
                                <a href="{{ route('patients.show', $patient->id) }}"
                                   class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">
                                    Voir
                                </a>
                                <a href="{{ route('patients.edit', $patient->id) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded text-xs hover:bg-yellow-600">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('patients.destroy', $patient->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Supprimer ce patient ?')"
                                            class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                Aucun patient enregistré.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $patients->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>