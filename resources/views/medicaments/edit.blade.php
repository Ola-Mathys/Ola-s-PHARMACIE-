@extends('layouts.app')

@section('page-title', 'Modifier un médicament')
@section('page-subtitle', 'Mettez à jour les informations')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-200px)]">
    <div class="card w-full max-w-2xl">
        <form action="{{ route('medicaments.update', $medicament) }}" method="POST">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>Code</label>
                    <input type="text" value="{{ $medicament->code }}" class="bg-gray-100" readonly>
                </div>
                <div>
                    <label>Nom *</label>
                    <input type="text" name="nom" value="{{ $medicament->nom }}" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>Catégorie *</label>
                    <input type="text" name="categorie" value="{{ $medicament->categorie }}" required>
                </div>
                <div>
                    <label>Fournisseur</label>
                    <select name="fournisseur_id">
                        <option value="">Aucun</option>
                        @foreach($fournisseurs ?? [] as $f)
                            <option value="{{ $f->id }}" {{ $medicament->fournisseur_id == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label>Quantité *</label>
                    <input type="number" name="quantite_stock" value="{{ $medicament->quantite_stock }}" required min="0">
                </div>
                <div>
                    <label>Prix achat (CFA)</label>
                    <input type="number" name="prix_achat" value="{{ $medicament->prix_achat }}" min="0" step="0.01">
                </div>
                <div>
                    <label>Prix vente (CFA) *</label>
                    <input type="number" name="prix_vente" value="{{ $medicament->prix_vente }}" required min="0" step="0.01">
                </div>
            </div>

            <div>
                <label>Date de péremption *</label>
                <input type="date" name="date_peremption" value="{{ $medicament->date_peremption->format('Y-m-d') }}" required>
            </div>

            <div>
                <label>Description</label>
                <textarea name="description" rows="2">{{ $medicament->description }}</textarea>
            </div>

            <div class="flex gap-4 mt-4">
                <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i> Mettre à jour</button>
                <a href="{{ route('medicaments.index') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection