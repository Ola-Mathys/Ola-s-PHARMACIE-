<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord — Pharmacien
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">⏳ Lots proches de péremption</h3>
                @if($lotsExpirant->isEmpty())
                    <p class="text-gray-500 text-sm">Aucun lot ne périme dans les 90 prochains jours.</p>
                @else
                    <table class="w-full text-sm text-left">
                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-2">Médicament</th>
                                <th>N° Lot</th>
                                <th>Quantité restante</th>
                                <th>Date de péremption</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lotsExpirant as $lot)
                                <tr class="border-b">
                                    <td class="py-2">{{ $lot->medicament->nom }}</td>
                                    <td>{{ $lot->numero_lot }}</td>
                                    <td>{{ $lot->quantite_restante }}</td>
                                    <td class="text-orange-600 font-medium">{{ $lot->date_peremption->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">📉 Médicaments en rupture / stock faible</h3>
                @if($medicamentsEnAlerte->isEmpty())
                    <p class="text-gray-500 text-sm">Tous les stocks sont au-dessus du seuil.</p>
                @else
                    <ul class="divide-y">
                        @foreach($medicamentsEnAlerte as $med)
                            <li class="py-2 flex justify-between text-sm">
                                <span>{{ $med->nom }}</span>
                                <span class="text-red-600 font-medium">{{ $med->stock_total }} / seuil {{ $med->seuil_alerte }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
