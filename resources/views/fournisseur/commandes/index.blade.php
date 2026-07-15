@extends('layouts.fournisseur')

@section('page-title', 'Mes commandes')
@section('page-subtitle', 'Commandes passées par la pharmacie')

@section('content')
<div class="card">
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $cmd)
                <tr>
                    <td>{{ $cmd->numero_commande }}</td>
                    <td>{{ \Carbon\Carbon::parse($cmd->date_commande)->format('d/m/Y H:i') }}</td>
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
                        <a href="{{ route('fournisseur.commandes.show', $cmd) }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        <i class="fas fa-box-open text-4xl block mb-2"></i>
                        Aucune commande reçue.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $commandes->links() }}</div>
</div>
@endsection