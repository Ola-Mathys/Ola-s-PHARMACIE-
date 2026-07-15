<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord — Administrateur
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Chiffre d'affaires aujourd'hui</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($chiffreAffairesJour, 0, ',', ' ') }} FCFA</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Chiffre d'affaires ce mois</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($chiffreAffairesMois, 0, ',', ' ') }} FCFA</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Ventes aujourd'hui</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $nbVentesJour }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Médicaments actifs</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $nbMedicaments }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-orange-400">
                    <p class="text-sm text-gray-500">Lots proches de péremption (90 jours)</p>
                    <p class="text-3xl font-bold text-orange-500">{{ $lotsExpirant }}</p>
                    <a href="#" class="text-sm text-orange-600 hover:underline">Voir les lots →</a>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-400">
                    <p class="text-sm text-gray-500">Médicaments en alerte de stock</p>
                    <p class="text-3xl font-bold text-red-500">{{ $medicamentsEnAlerte }}</p>
                    <a href="#" class="text-sm text-red-600 hover:underline">Voir le stock →</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
