@extends('layouts.app')

@section('page-title', 'Détail du médicament')
@section('page-subtitle', $medicament->nom)

@section('content')
<div class="card">
    <div class="grid grid-cols-2 gap-4">
        <div><strong>Code :</strong> {{ $medicament->code }}</div>
        <div><strong>Nom :</strong> {{ $medicament->nom }}</div>
        <div><strong>Catégorie :</strong> {{ $medicament->categorie }}</div>
        <div><strong>Stock :</strong> {{ $medicament->quantite_stock }}</div>
        <div><strong>Prix vente :</strong> {{ number_format($medicament->prix_vente, 0, ',', ' ') }} CFA</div>
        <div><strong>Péremption :</strong> {{ $medicament->date_peremption->format('d/m/Y') }}</div>
        <div><strong>Description :</strong> {{ $medicament->description ?? 'Aucune' }}</div>
    </div>
    <div class="mt-4">
        <a href="{{ route('medicaments.index') }}" class="btn-primary"><i class="fas fa-arrow-left mr-2"></i> Retour</a>
    </div>
</div>
@endsection