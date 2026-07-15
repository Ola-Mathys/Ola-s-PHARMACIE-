@extends('layouts.client')

@section('page-title', 'Nouvelle commande')
@section('page-subtitle', 'Passez votre commande')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Choisissez vos médicaments</h2>
        <a href="{{ route('client.commandes.index') }}" class="btn-outline"><i class="fas fa-arrow-left mr-2"></i> Retour</a>
    </div>

    @if($medicaments->isEmpty())
        <div class="alert-danger">
            <i class="fas fa-exclamation-circle mr-2"></i>
            Aucun médicament disponible actuellement. Veuillez réessayer plus tard.
        </div>
    @else
        <!-- Formulaire d'ajout au panier (un article à la fois) -->
        <form action="{{ route('client.commandes.ajouterPanier') }}" method="POST" class="mb-6" id="addToCartForm">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Médicament</label>
                    <select name="medicament_id" id="medicament-select" class="w-full px-4 py-2 border rounded-xl" required>
                        <option value="">-- Choisir --</option>
                        @foreach($medicaments as $m)
                            <option value="{{ $m->id }}" data-prix="{{ $m->prix_vente }}">
                                {{ $m->nom }} ({{ $m->prix_vente }} CFA, stock {{ $m->quantite_stock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Quantité</label>
                    <input type="number" name="quantite" id="quantite" value="1" min="1" class="w-full px-4 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Prix unitaire (CFA)</label>
                    <input type="text" id="prix_unitaire" readonly class="w-full px-4 py-2 border rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total ligne (CFA)</label>
                    <input type="text" id="total_ligne" readonly class="w-full px-4 py-2 border rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-bold">
                </div>
                <div class="md:col-span-4">
                    <button type="submit" class="btn-primary w-full"><i class="fas fa-cart-plus mr-2"></i> Ajouter au panier</button>
                </div>
            </div>
        </form>

        <!-- Panier -->
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Votre panier</h3>
        @if(empty($cart))
            <p class="text-gray-500 dark:text-gray-400">Votre panier est vide.</p>
        @else
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>Médicament</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $qty)
                            @php
                                $med = $medicaments->firstWhere('id', $id);
                                if (!$med) continue;
                                $total += $med->prix_vente * $qty;
                            @endphp
                            <tr>
                                <td>{{ $med->nom }}</td>
                                <td>{{ $qty }}</td>
                                <td>{{ number_format($med->prix_vente, 0, ',', ' ') }} CFA</td>
                                <td>{{ number_format($med->prix_vente * $qty, 0, ',', ' ') }} CFA</td>
                                <td>
                                    <form action="{{ route('client.commandes.retirerPanier') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="medicament_id" value="{{ $id }}">
                                        <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-times"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-right font-bold">Total HT</td>
                            <td>{{ number_format($total, 0, ',', ' ') }} CFA</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right font-bold">TVA (18%)</td>
                            <td>{{ number_format($total * 0.18, 0, ',', ' ') }} CFA</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right font-bold text-lg">Total TTC</td>
                            <td class="font-bold text-lg">{{ number_format($total * 1.18, 0, ',', ' ') }} CFA</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex gap-4">
                <form action="{{ route('client.commandes.store') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-success"><i class="fas fa-check mr-2"></i> Passer la commande</button>
                </form>
                <form action="{{ route('client.commandes.viderPanier') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-danger"><i class="fas fa-trash mr-2"></i> Vider le panier</button>
                </form>
            </div>
        @endif
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('medicament-select');
        const quantite = document.getElementById('quantite');
        const prixUnitaire = document.getElementById('prix_unitaire');
        const totalLigne = document.getElementById('total_ligne');

        function updatePrix() {
            const selected = select.options[select.selectedIndex];
            const prix = selected ? selected.dataset.prix : 0;
            const qty = parseInt(quantite.value) || 0;
            prixUnitaire.value = prix ? Number(prix).toLocaleString('fr-FR') : '';
            totalLigne.value = prix ? (prix * qty).toLocaleString('fr-FR') : '';
        }

        select.addEventListener('change', updatePrix);
        quantite.addEventListener('input', updatePrix);
        // Initialiser si un médicament est déjà sélectionné
        updatePrix();
    });
</script>
@endpush
@endsection