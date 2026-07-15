@extends('layouts.app')

@section('page-title', 'Commandes fournisseurs')
@section('page-subtitle', 'Gestion des réapprovisionnements')

@section('content')
<div class="card">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold">Commandes</h2>
        <a href="{{ route('commandes.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Nouvelle commande
        </a>
        <a href="{{ route('commandes.export.excel') }}" class="btn-success">
            <i class="fas fa-file-excel mr-2"></i> Exporter Excel
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success"><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-danger"><i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Fournisseur</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $cmd)
                <tr>
                    <td class="font-medium">{{ $cmd->numero_commande }}</td>
                    <td>{{ $cmd->fournisseur->nom }}</td>
                    <td>{{ $cmd->date_commande->format('d/m/Y') }}</td>
                    <td>{{ number_format($cmd->total_ttc, 0, ',', ' ') }} CFA</td>
                    <td>
                        <span class="badge
                            {{ $cmd->statut == 'recue' ? 'badge-success' : '' }}
                            {{ $cmd->statut == 'en_attente' ? 'badge-warning' : '' }}
                            {{ $cmd->statut == 'annulee' ? 'badge-danger' : '' }}">
                            {{ ucfirst($cmd->statut) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('commandes.show', $cmd) }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($cmd->statut == 'en_attente')
                            <form action="{{ route('commandes.recevoir', $cmd) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800" title="Recevoir">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </form>
                            <form action="{{ route('commandes.annuler', $cmd) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Annuler">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-truck-loading text-4xl block mb-2"></i>
                        Aucune commande.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $commandes->links() }}</div>
</div>
@endsection