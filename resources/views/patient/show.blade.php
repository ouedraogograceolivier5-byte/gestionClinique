<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mon profil
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $patient->nom }} {{ $patient->prenom }}
                    </h3>
                    <a href="{{ route('patients.edit', $patient->id) }}"
                       class="bg-yellow-500 text-white px-4 py-2 rounded-md text-sm hover:bg-yellow-600">
                        Modifier
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-xs uppercase mb-1">Email</p>
                        <p class="font-medium">{{ $patient->user->email }}</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-xs uppercase mb-1">Téléphone</p>
                        <p class="font-medium">{{ $patient->telephone }}</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-xs uppercase mb-1">Sexe</p>
                        <p class="font-medium">{{ $patient->sexe }}</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-xs uppercase mb-1">Date de naissance</p>
                        <p class="font-medium">{{ \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') }}</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-xs uppercase mb-1">Groupe sanguin</p>
                        <p class="font-medium">{{ $patient->groupe_sanguin ?? '—' }}</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-xs uppercase mb-1">Adresse</p>
                        <p class="font-medium">{{ $patient->adresse ?? '—' }}</p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                        <p class="text-gray-500 text-xs uppercase mb-1">Antécédents médicaux</p>
                        <p class="font-medium">{{ $patient->antecedents_medicaux ?? '—' }}</p>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>