@extends('layouts.fournisseur')

@section('page-title', 'Détail commande')
@section('page-subtitle', 'Commande N° ' . $commande->numero_commande)

@section('content')
<div class="card max-w-2xl mx-auto">
    <div class="grid grid-cols-2 gap-4">
        <div><strong>N° Commande :</strong> {{ $commande->numero_commande }}</div>
        <div><strong>Date :</strong> {{ \Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y H:i') }}</div>
        <div><strong>Statut :</strong>
            <span class="badge 
                {{ $commande->statut == 'recue' ? 'badge-success' : '' }}
                {{ $commande->statut == 'en_attente' ? 'badge-warning' : '' }}
                {{ $commande->statut == 'annulee' ? 'badge-danger' : '' }}">
                {{ ucfirst($commande->statut) }}
            </span>
        </div>
        <div><strong>Total TTC :</strong> {{ number_format($commande->total_ttc, 0, ',', ' ') }} CFA</div>
    </div>

    <hr class="my-4">

    <h3 class="text-lg font-semibold">Articles</h3>
    <table class="mt-2">
        <thead><tr><th>Médicament</th><th>Qté</th><th>Prix unitaire</th><th>Total</th></tr></thead>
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
    </table>

    <div class="mt-4">
        <a href="{{ route('fournisseur.commandes.index') }}" class="btn-outline"><i class="fas fa-arrow-left mr-2"></i> Retour</a>
    </div>
</div>
@endsection