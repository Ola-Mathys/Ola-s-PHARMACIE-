<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord — Vente
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Mes ventes aujourd'hui</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $mesVentesJour }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Montant total vendu aujourd'hui</p>
                    <p class="text-3xl font-bold text-green-600">{{ number_format($montantVenduJour, 0, ',', ' ') }} FCFA</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <p class="text-gray-500 mb-4">Prêt à enregistrer une nouvelle vente ?</p>
                <a href="#" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700">
                    + Nouvelle vente
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
