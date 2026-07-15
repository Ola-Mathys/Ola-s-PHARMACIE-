@extends('layouts.app')

@section('page-title', 'Rapports')
@section('page-subtitle', 'Bilan mensuel et annuel')

@section('content')
<div class="card">
    <form method="GET" class="flex flex-wrap gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium">Mois</label>
            <select name="month" class="px-4 py-2 border rounded-xl">
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $i == $month ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                    </option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Année</label>
            <select name="year" class="px-4 py-2 border rounded-xl">
                @for($y = 2020; $y <= date('Y'); $y++)
                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary">
                <i class="fas fa-filter mr-2"></i> Filtrer
            </button>
            <a href="{{ route('reports.index') }}" class="btn-outline">
                <i class="fas fa-undo mr-2"></i> Réinitialiser
            </a>
        </div>
        <div class="flex items-end">
            <a href="{{ route('reports.export.pdf', ['year' => $year, 'month' => $month]) }}" class="btn-danger">
                <i class="fas fa-file-pdf mr-2"></i> Exporter PDF
            </a>
        </div>
    </form>

    <!-- Indicateurs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-blue-100 dark:bg-blue-900/30 p-4 rounded-xl">
            <p class="text-sm text-gray-600 dark:text-gray-400">Chiffre d'affaires</p>
            <p class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                {{ number_format($totalCA, 0, ',', ' ') }} CFA
            </p>
        </div>
        <div class="bg-green-100 dark:bg-green-900/30 p-4 rounded-xl">
            <p class="text-sm text-gray-600 dark:text-gray-400">Nombre de ventes</p>
            <p class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $totalVentes }}</p>
        </div>
    </div>

    <!-- Liste des ventes -->
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Facture</th>
                    <th>Client</th>
                    <th>Total TTC</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventes as $vente)
                <tr>
                    <td class="font-medium">{{ $vente->numero_facture }}</td>
                    <td>{{ $vente->client->nom_complet ?? 'Non renseigné' }}</td>
                    <td>{{ number_format($vente->total_ttc, 0, ',', ' ') }} CFA</td>
                    <td>{{ $vente->date_vente->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-8 text-gray-500">
                        <i class="fas fa-chart-bar text-4xl block mb-2"></i>
                        Aucune vente pour cette période.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection