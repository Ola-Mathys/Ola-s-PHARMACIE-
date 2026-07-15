

<?php $__env->startSection('page-title', 'Nouvelle vente'); ?>
<?php $__env->startSection('page-subtitle', 'Enregistrez une vente'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-center min-h-[calc(100vh-200px)]">
    <div class="card w-full max-w-3xl">
        <form action="<?php echo e(route('ventes.store')); ?>" method="POST" id="venteForm">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>Client</label>
                    <select name="client_id">
                        <option value="">Client non renseigné</option>
                        <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->nom_complet); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label>Mode de paiement *</label>
                    <select name="mode_paiement" required>
                        <option value="especes">Espèces</option>
                        <option value="carte">Carte bancaire</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="cheque">Chèque</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Articles</h3>
                <div id="items-container">
                    <div class="item-row grid grid-cols-4 gap-2 mb-2">
                        <select name="items[0][medicament_id]" class="w-full px-3 py-2 border rounded-xl" required>
                            <option value="">Sélectionner...</option>
                            <?php $__currentLoopData = $medicaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($m->id); ?>"><?php echo e($m->nom); ?> (<?php echo e($m->quantite_stock); ?> en stock)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <input type="number" name="items[0][quantite]" placeholder="Qté" class="w-full px-3 py-2 border rounded-xl" required min="1">
                        <input type="number" name="items[0][prix]" placeholder="Prix" class="w-full px-3 py-2 border rounded-xl bg-gray-100" readonly>
                        <button type="button" class="text-red-600" onclick="removeItem(this)">✕</button>
                    </div>
                </div>
                <button type="button" class="btn-primary text-sm mt-2" onclick="addItem()">
                    <i class="fas fa-plus"></i> Ajouter un article
                </button>
            </div>

            <div class="grid grid-cols-3 gap-4 mt-4">
                <div>
                    <label>Total HT</label>
                    <input type="text" id="total_ht" class="bg-gray-100" readonly>
                </div>
                <div>
                    <label>TVA (18%)</label>
                    <input type="text" id="tva" class="bg-gray-100" readonly>
                </div>
                <div>
                    <label>Total TTC</label>
                    <input type="text" id="total_ttc" class="bg-gray-100 font-bold" readonly>
                </div>
            </div>

            <div class="mt-4">
                <label>Commentaire</label>
                <textarea name="commentaire" rows="2"></textarea>
            </div>

            <div class="flex gap-4 mt-4">
                <button type="submit" class="btn-success"><i class="fas fa-check mr-2"></i> Valider la vente</button>
                <a href="<?php echo e(route('ventes.index')); ?>" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    let itemIndex = 1;
    const medicaments = <?php echo json_encode($medicaments, 15, 512) ?>;

    function addItem() {
        const container = document.getElementById('items-container');
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-4 gap-2 mb-2';
        row.innerHTML = `
            <select name="items[${itemIndex}][medicament_id]" class="w-full px-3 py-2 border rounded-xl" required>
                <option value="">Sélectionner...</option>
                ${medicaments.map(m => `<option value="${m.id}">${m.nom} (${m.quantite_stock} en stock)</option>`).join('')}
            </select>
            <input type="number" name="items[${itemIndex}][quantite]" placeholder="Qté" class="w-full px-3 py-2 border rounded-xl" required min="1">
            <input type="number" name="items[${itemIndex}][prix]" placeholder="Prix" class="w-full px-3 py-2 border rounded-xl bg-gray-100" readonly>
            <button type="button" class="text-red-600" onclick="removeItem(this)">✕</button>
        `;
        container.appendChild(row);
        itemIndex++;
        updateTotals();
    }

    function removeItem(btn) {
        btn.closest('.item-row').remove();
        updateTotals();
    }

    function updateTotals() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qte = row.querySelector('input[name*="quantite"]');
            const prix = row.querySelector('input[name*="prix"]');
            if (qte && prix && qte.value && prix.value) {
                total += parseFloat(qte.value) * parseFloat(prix.value);
            }
        });
        document.getElementById('total_ht').value = total.toFixed(2);
        document.getElementById('tva').value = (total * 0.18).toFixed(2);
        document.getElementById('total_ttc').value = (total * 1.18).toFixed(2);
    }

    document.addEventListener('change', function(e) {
        if (e.target.name && e.target.name.includes('medicament_id')) {
            const row = e.target.closest('.item-row');
            const prixInput = row.querySelector('input[name*="prix"]');
            const medicament = medicaments.find(m => m.id == e.target.value);
            if (medicament) prixInput.value = medicament.prix_vente;
            updateTotals();
        }
        if (e.target.name && e.target.name.includes('quantite')) updateTotals();
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/ventes/create.blade.php ENDPATH**/ ?>