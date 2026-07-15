@extends('layouts.app')

@section('page-title', 'Commandes clients')
@section('page-subtitle', 'Gestion des commandes passées par les clients')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Liste des commandes</h2>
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
                    <th>Client</th>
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
                    <td>{{ $cmd->client->nom_complet ?? 'Client inconnu' }}</td>
                    <td>{{ $cmd->date_commande->format('d/m/Y H:i') }}</td>
                    <td>{{ number_format($cmd->total_ttc, 0, ',', ' ') }} CFA</td>
                    <td>
                        <span class="badge 
                            {{ $cmd->statut == 'en_attente' ? 'badge-warning' : '' }}
                            {{ $cmd->statut == 'validee' ? 'badge-info' : '' }}
                            {{ $cmd->statut == 'envoyee_fournisseur' ? 'badge-info' : '' }}
                            {{ $cmd->statut == 'livree' ? 'badge-success' : '' }}
                            {{ $cmd->statut == 'annulee' ? 'badge-danger' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $cmd->statut)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.commandes.show', $cmd) }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-shopping-cart text-4xl block mb-2"></i>
                        Aucune commande client.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $commandes->links() }}</div>
</div>
@endsection