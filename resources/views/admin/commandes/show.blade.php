@extends('layouts.app')

@section('page-title', 'Détail de la commande')
@section('page-subtitle', 'Commande N° ' . $commande->numero_commande)

@section('content')
<div class="card max-w-3xl mx-auto">
    <div class="grid grid-cols-2 gap-4">
        <div><strong>N° Commande :</strong> {{ $commande->numero_commande }}</div>
        <div><strong>Date :</strong> {{ $commande->date_commande->format('d/m/Y H:i') }}</div>
        <div><strong>Client :</strong> {{ $commande->client->nom_complet ?? 'Inconnu' }}</div>
        <div><strong>Email :</strong> {{ $commande->client->email ?? 'Non renseigné' }}</div>
        <div><strong>Téléphone :</strong> {{ $commande->client->telephone ?? 'Non renseigné' }}</div>
        <div><strong>Statut :</strong>
            <span class="badge 
                {{ $commande->statut == 'en_attente' ? 'badge-warning' : '' }}
                {{ $commande->statut == 'validee' ? 'badge-info' : '' }}
                {{ $commande->statut == 'envoyee_fournisseur' ? 'badge-info' : '' }}
                {{ $commande->statut == 'livree' ? 'badge-success' : '' }}
                {{ $commande->statut == 'annulee' ? 'badge-danger' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}
            </span>
        </div>
    </div>

    <hr class="my-4">

    <h3 class="text-lg font-semibold">Articles</h3>
    <table class="mt-2">
        <thead>
            <tr>
                <th>Médicament</th>
                <th>Qté</th>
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
    </table>

    <div class="mt-4 flex flex-wrap gap-3">
        <a href="{{ route('admin.commandes.index') }}" class="btn-outline"><i class="fas fa-arrow-left mr-2"></i> Retour</a>

        @if($commande->statut == 'en_attente')
            <form action="{{ route('admin.commandes.valider', $commande) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-primary"><i class="fas fa-check mr-2"></i> Valider</button>
            </form>
        @endif

        @if($commande->statut == 'validee')
            <form action="{{ route('admin.commandes.envoyerFournisseur', $commande) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-info" style="background:#8b5cf6; color:white; padding:0.5rem 1.2rem; border-radius:10px; border:none;"><i class="fas fa-truck mr-2"></i> Envoyer au fournisseur</button>
            </form>
        @endif

        @if($commande->statut == 'envoyee_fournisseur')
            <form action="{{ route('admin.commandes.livrer', $commande) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-success"><i class="fas fa-check-double mr-2"></i> Livrer</button>
            </form>
        @endif

        @if(in_array($commande->statut, ['validee', 'envoyee_fournisseur', 'livree']))
            <form action="{{ route('admin.commandes.envoyerFacture', $commande) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-primary" style="background:#f59e0b;"><i class="fas fa-envelope mr-2"></i> Envoyer facture</button>
            </form>
            <a href="{{ route('admin.commandes.facturePdf', $commande) }}" class="btn-danger"><i class="fas fa-file-pdf mr-2"></i> Télécharger PDF</a>
        @endif
    </div>
</div>
@endsection