<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord — Gestion de stock
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-400">
                    <p class="text-sm text-gray-500">Lots déjà périmés (encore en stock)</p>
                    <p class="text-3xl font-bold text-red-500">{{ $lotsExpires }}</p>
                    <p class="text-xs text-gray-400 mt-1">À retirer du stock rapidement</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-orange-400">
                    <p class="text-sm text-gray-500">Médicaments sous le seuil d'alerte</p>
                    <p class="text-3xl font-bold text-orange-500">{{ $medicamentsEnAlerte->count() }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">📦 Médicaments à réapprovisionner</h3>
                @if($medicamentsEnAlerte->isEmpty())
                    <p class="text-gray-500 text-sm">Rien à signaler pour le moment.</p>
                @else
                    <ul class="divide-y">
                        @foreach($medicamentsEnAlerte as $med)
                            <li class="py-2 flex justify-between text-sm">
                                <span>{{ $med->nom }}</span>
                                <span class="text-orange-600 font-medium">{{ $med->stock_total }} / seuil {{ $med->seuil_alerte }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
