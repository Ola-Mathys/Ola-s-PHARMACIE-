@extends('layouts.app')

@section('page-title', 'Nouvelle commande d\'achat')
@section('page-subtitle', 'Réapprovisionnement en médicaments')

@section('content')
<div class="card">
    <form action="{{ route('commandes.store') }}" method="POST" id="commandeForm">
        @csrf

        <!-- Informations générales -->
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium">Fournisseur *</label>
                <select name="fournisseur_id" class="w-full px-4 py-2 border rounded-xl" required>
                    <option value="">Sélectionner...</option>
                    @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Date de commande *</label>
                <input type="date" name="date_commande" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border rounded-xl" required>
            </div>
        </div>

        <!-- Liste des articles -->
        <div class="mb-4">
            <h3 class="text-lg font-semibold mb-2">Articles</h3>
            <div class="overflow-x-auto">
                <table class="w-full" id="articles-table">
                    <thead>
                        <tr>
                            <th class="text-left">Médicament</th>
                            <th class="text-left">Quantité</th>
                            <th class="text-left">Prix unitaire (CFA)</th>
                            <th class="text-left">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="items-container">
                        <!-- Ligne initiale -->
                        <tr class="item-row">
                            <td>
                                <select name="items[0][medicament_id]" class="w-full px-3 py-2 border rounded-xl medicament-select" required>
                                    <option value="">Sélectionner...</option>
                                    @foreach($medicaments as $m)
                                        <option value="{{ $m->id }}" data-prix="{{ $m->prix_achat }}">
                                            {{ $m->nom }} (stock: {{ $m->quantite_stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="items[0][quantite]" placeholder="Qté" class="w-full px-3 py-2 border rounded-xl qty" required min="1">
                            </td>
                            <td>
                                <input type="number" name="items[0][prix_unitaire]" placeholder="Prix unitaire" class="w-full px-3 py-2 border rounded-xl price" required min="0" step="0.01">
                            </td>
                            <td>
                                <input type="text" name="items[0][total]" placeholder="Total" class="w-full px-3 py-2 border rounded-xl bg-gray-100 line-total" readonly>
                            </td>
                            <td>
                                <button type="button" class="text-red-600 remove-row" title="Supprimer cette ligne">✕</button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5">
                                <button type="button" id="add-row" class="btn-primary text-sm mt-2">
                                    <i class="fas fa-plus"></i> Ajouter une ligne
                                </button>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Totaux généraux -->
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium">Total HT</label>
                <input type="text" id="total_ht" class="w-full px-4 py-2 border rounded-xl bg-gray-100" readonly>
            </div>
            <div>
                <label class="block text-sm font-medium">TVA (18%)</label>
                <input type="text" id="tva" class="w-full px-4 py-2 border rounded-xl bg-gray-100" readonly>
            </div>
            <div>
                <label class="block text-sm font-medium">Total TTC</label>
                <input type="text" id="total_ttc" class="w-full px-4 py-2 border rounded-xl bg-gray-100 font-bold" readonly>
            </div>
        </div>

        <!-- Commentaire -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Commentaire</label>
            <textarea name="commentaire" rows="2" class="w-full px-4 py-2 border rounded-xl"></textarea>
        </div>

        <!-- Boutons -->
        <div class="flex gap-4">
            <button type="submit" class="btn-success"><i class="fas fa-check mr-2"></i> Créer la commande</button>
            <a href="{{ route('commandes.index') }}" class="btn-outline">Annuler</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let itemIndex = 1;

    // Données des médicaments pour les options
    const medicaments = @json($medicaments->map(function($m) {
        return ['id' => $m->id, 'nom' => $m->nom, 'prix_achat' => $m->prix_achat];
    }));

    // Ajouter une ligne
    document.getElementById('add-row').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const row = document.createElement('tr');
        row.className = 'item-row';
        row.innerHTML = `
            <td>
                <select name="items[${itemIndex}][medicament_id]" class="w-full px-3 py-2 border rounded-xl medicament-select" required>
                    <option value="">Sélectionner...</option>
                    ${medicaments.map(m => `<option value="${m.id}" data-prix="${m.prix_achat}">${m.nom}</option>`).join('')}
                </select>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][quantite]" placeholder="Qté" class="w-full px-3 py-2 border rounded-xl qty" required min="1">
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][prix_unitaire]" placeholder="Prix unitaire" class="w-full px-3 py-2 border rounded-xl price" required min="0" step="0.01">
            </td>
            <td>
                <input type="text" name="items[${itemIndex}][total]" placeholder="Total" class="w-full px-3 py-2 border rounded-xl bg-gray-100 line-total" readonly>
            </td>
            <td>
                <button type="button" class="text-red-600 remove-row" title="Supprimer cette ligne">✕</button>
            </td>
        `;
        container.appendChild(row);
        itemIndex++;

        // Attacher les événements à la nouvelle ligne
        attachEvents(row);
    });

    // Supprimer une ligne
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            const row = e.target.closest('.item-row');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                updateTotals();
            } else {
                alert('Vous devez garder au moins une ligne.');
            }
        }
    });

    // Attacher les événements à une ligne
    function attachEvents(row) {
        const select = row.querySelector('.medicament-select');
        const qty = row.querySelector('.qty');
        const price = row.querySelector('.price');
        const total = row.querySelector('.line-total');

        // Mise à jour du prix unitaire quand on change de médicament
        select.addEventListener('change', function() {
            const prix = this.options[this.selectedIndex]?.getAttribute('data-prix') || 0;
            price.value = prix;
            updateLineTotal(qty, price, total);
            updateTotals();
        });

        // Recalcul quand la quantité ou le prix change
        qty.addEventListener('input', function() {
            updateLineTotal(qty, price, total);
            updateTotals();
        });
        price.addEventListener('input', function() {
            updateLineTotal(qty, price, total);
            updateTotals();
        });

        // Initialiser si déjà rempli
        if (select.value && qty.value && price.value) {
            updateLineTotal(qty, price, total);
            updateTotals();
        }
    }

    // Calcul du total d'une ligne
    function updateLineTotal(qty, price, total) {
        const q = parseFloat(qty.value) || 0;
        const p = parseFloat(price.value) || 0;
        total.value = (q * p).toFixed(0);
    }

    // Calcul des totaux généraux
    function updateTotals() {
        let totalHT = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const totalInput = row.querySelector('.line-total');
            if (totalInput) {
                totalHT += parseFloat(totalInput.value) || 0;
            }
        });
        const tva = totalHT * 0.18;
        const totalTTC = totalHT + tva;

        document.getElementById('total_ht').value = totalHT.toFixed(2);
        document.getElementById('tva').value = tva.toFixed(2);
        document.getElementById('total_ttc').value = totalTTC.toFixed(2);
    }

    // Attacher les événements aux lignes existantes au chargement
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.item-row').forEach(row => {
            attachEvents(row);
        });
        updateTotals();
    });
</script>
@endpush
@endsection