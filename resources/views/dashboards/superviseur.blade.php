<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Espace Directeur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-900 dark:text-gray-100">
                    {{ __('Bienvenue') }}, {{ Auth::user()->name }}. {{ __('Vue globale de la direction.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <x-kpi-card label="Effectif actif" :value="$nbAgentsActifs" color="indigo" />
                <x-kpi-card label="Contrats actifs" :value="$nbContratsActifs" color="green" />
                <x-kpi-card label="Absences en attente de validation" :value="$nbAbsencesEnAttente" color="amber" />
            </div>

        </div>
    </div>
</x-app-layout>
