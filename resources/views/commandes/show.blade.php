@extends('layouts.app')

@section('page-title', 'Détail de la commande')
@section('page-subtitle', 'Commande N° {{ $commande->numero_commande }}')

@section('content')
<div class="card">
    <div class="grid grid-cols-2 gap-4">
        <div><strong>Fournisseur :</strong> {{ $commande->fournisseur->nom }}</div>
        <div><strong>Date :</strong> {{ $commande->date_commande->format('d/m/Y') }}</div>
        <div><strong>Statut :</strong>
            <span class="badge
                {{ $commande->statut == 'recue' ? 'badge-success' : '' }}
                {{ $commande->statut == 'en_attente' ? 'badge-warning' : '' }}
                {{ $commande->statut == 'annulee' ? 'badge-danger' : '' }}">
                {{ ucfirst($commande->statut) }}
            </span>
        </div>
        <div><strong>Créée par :</strong> {{ $commande->user->name }}</div>
    </div>

    <table class="mt-4">
        <thead>
            <tr>
                <th>Médicament</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commande->details as $detail)
            <tr>
                <td>{{ $detail->medicament->nom }}</td>
                <td>{{ $detail->quantite }}</td>
                <td>{{ number_format($detail->prix_unitaire, 0, ',', ' ') }} CFA</td>
                <td>{{ number_format($detail->total, 0, ',', ' ') }} CFA</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right"><strong>Total HT</strong></td>
                <td>{{ number_format($commande->total_ht, 0, ',', ' ') }} CFA</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right"><strong>TVA (18%)</strong></td>
                <td>{{ number_format($commande->tva, 0, ',', ' ') }} CFA</td>
            </tr>
            <tr>
                <td colspan="3" class="text-right"><strong>Total TTC</strong></td>
                <td><strong>{{ number_format($commande->total_ttc, 0, ',', ' ') }} CFA</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="mt-4">
        <a href="{{ route('commandes.index') }}" class="btn-primary"><i class="fas fa-arrow-left mr-2"></i> Retour</a>
    </div>
</div>
@endsection