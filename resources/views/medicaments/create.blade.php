@extends('layouts.app')

@section('page-title', 'Ajouter un médicament')
@section('page-subtitle', 'Remplissez les informations')

@section('content')
<div style="display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 180px);">
    <div class="card" style="width: 100%; max-width: 600px; padding: 2rem;">
        <form action="{{ route('medicaments.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Code *</label>
                <input type="text" name="code" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                <input type="text" name="nom" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                <input type="text" name="categorie" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantité *</label>
                    <input type="number" name="quantite_stock" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required min="0">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prix vente (CFA) *</label>
                    <input type="number" name="prix_vente" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required min="0" step="0.01">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Date de péremption *</label>
                <input type="date" name="date_peremption" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="2" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="btn-success"><i class="fas fa-save mr-2"></i> Enregistrer</button>
                <a href="{{ route('medicaments.index') }}" class="text-gray-600 hover:text-gray-800">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection