@extends('layouts.client')

@section('page-title', 'Commandes fournisseurs')
@section('page-subtitle', 'Gestion des réapprovisionnements')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Commandes</h2>
        <a href="{{ route('client.commandes.create') }}" class="btn-primary"><i class="fas fa-plus"></i> Nouvelle commande</a>
    </div>

    @if($commandes->isEmpty())
        <p class="text-gray-500 dark:text-gray-400 text-center py-8">Aucune commande passée.</p>
    @else
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Date</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th>Actions</th>
                        <th>Paiement</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commandes as $cmd)
                    <tr>
                        <td>{{ $cmd->numero_commande }}</td>
                        <td>{{ $cmd->date_commande->format('d/m/Y H:i') }}</td>
                        <td>{{ number_format($cmd->total_ttc, 0, ',', ' ') }} CFA</td>
                        <td>
                            @php
                                $statutLabels = [
                                    'en_attente' => 'En attente',
                                    'validee' => 'Validée',
                                    'envoyee_fournisseur' => 'Envoyée au fournisseur',
                                    'livree' => 'Livrée',
                                    'annulee' => 'Annulée'
                                ];
                                $statutClasses = [
                                    'en_attente' => 'badge-warning',
                                    'validee' => 'badge-info',
                                    'envoyee_fournisseur' => 'badge-info',
                                    'livree' => 'badge-success',
                                    'annulee' => 'badge-danger'
                                ];
                            @endphp
                            <span class="badge {{ $statutClasses[$cmd->statut] ?? 'badge-secondary' }}">
                                {{ $statutLabels[$cmd->statut] ?? ucfirst($cmd->statut) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('client.commandes.show', $cmd) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                        <td>
                            @if($cmd->statut_paiement == 'paye')
                                <span class="badge badge-success">Payé</span>
                        @else
                            <span class="badge badge-warning">En attente</span>
                            <a href="{{ route('client.commandes.paiement', $cmd) }}" class="btn-primary text-xs ml-2">Payer</a>
                        @endif
                    </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection