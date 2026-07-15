

<?php $__env->startSection('page-title', 'Gestion des médicaments'); ?>
<?php $__env->startSection('page-subtitle', 'Liste complète des médicaments en stock'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <!-- Formulaire de recherche avec filtres -->
        <form action="<?php echo e(route('medicaments.search')); ?>" method="GET" class="w-full flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Rechercher</label>
                <input type="text" name="q" placeholder="🔍 Nom, code, catégorie..." 
                       value="<?php echo e(request('q')); ?>" 
                       class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-600">
                    <input type="checkbox" name="stock_faible" value="on" <?php echo e(request('stock_faible') ? 'checked' : ''); ?>>
                    Stock faible
                </label>
            </div>

            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-600">
                    <input type="checkbox" name="perimes" value="on" <?php echo e(request('perimes') ? 'checked' : ''); ?>>
                    Périmés
                </label>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Fournisseur</label>
                <select name="fournisseur_id" class="px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    <?php $__currentLoopData = $fournisseurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($f->id); ?>" <?php echo e(request('fournisseur_id') == $f->id ? 'selected' : ''); ?>><?php echo e($f->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <button type="submit" class="btn-primary h-10">
                <i class="fas fa-filter mr-1"></i> Filtrer
            </button>

            <a href="<?php echo e(route('medicaments.index')); ?>" class="btn-outline h-10">
                <i class="fas fa-times mr-1"></i> Réinitialiser
            </a>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('medicaments.export.excel')); ?>" class="btn-success text-sm">
                <i class="fas fa-file-excel mr-1"></i> Excel
            </a>
            <a href="<?php echo e(route('medicaments.export.pdf')); ?>" class="btn-danger text-sm">
                <i class="fas fa-file-pdf mr-1"></i> PDF
            </a>
            <a href="<?php echo e(route('medicaments.create')); ?>" class="btn-primary">
                <i class="fas fa-plus"></i> Nouveau
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Stock</th>
                    <th>Prix vente</th>
                    <th>Péremption</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $medicaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="font-mono text-sm"><?php echo e($med->code); ?></span></td>
                    <td class="font-medium"><?php echo e($med->nom); ?></td>
                    <td><span class="badge badge-info"><?php echo e($med->categorie); ?></span></td>
                    <td>
                        <span class="<?php echo e($med->quantite_stock <= 10 ? 'text-red-600 font-bold' : ''); ?>">
                            <?php echo e($med->quantite_stock); ?>

                        </span>
                        <?php if($med->quantite_stock <= 10): ?>
                            <span class="badge badge-danger ml-1">⚠️</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e(number_format($med->prix_vente, 0, ',', ' ')); ?> CFA</td>
                    <td>
                        <span class="<?php echo e($med->date_peremption < now() ? 'text-red-600 font-bold' : ''); ?>">
                            <?php echo e($med->date_peremption->format('d/m/Y')); ?>

                        </span>
                        <?php if($med->date_peremption < now()): ?>
                            <span class="badge badge-danger ml-1">Périmé</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?php echo e(route('medicaments.edit', $med)); ?>" class="text-blue-600 hover:text-blue-800" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('medicaments.destroy', $med)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce médicament ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-500">
                        <i class="fas fa-pills text-4xl block mb-2"></i>
                        Aucun médicament trouvé.
                        <a href="<?php echo e(route('medicaments.create')); ?>" class="text-blue-600 hover:underline block mt-1">Ajoutez-en un !</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($medicaments->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/medicaments/index.blade.php ENDPATH**/ ?>