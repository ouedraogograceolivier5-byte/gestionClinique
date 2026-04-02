<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Espace Patient') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Carte de bienvenue --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-center gap-4">
                    <img src="{{ asset('favicon.ico') }}" alt="Logo" class="w-12 h-12">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Bienvenue, {{ Auth::user()->name }} 👋
                        </h3>
                        <p class="text-sm text-gray-500">
                            Gérez votre profil et vos rendez-vous depuis cet espace.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>