

<?php $__env->startSection('page-title', 'Historique des ventes'); ?>
<?php $__env->startSection('page-subtitle', 'Toutes les ventes enregistrées'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-xl font-bold text-gray-800">Ventes</h2>
        <a href="<?php echo e(route('ventes.create')); ?>" class="btn-success"><i class="fas fa-plus"></i> Nouvelle vente</a>
    </div>

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Facture</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Paiement</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $ventes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-mono font-medium"><?php echo e($vente->numero_facture); ?></td>
                    <td><?php echo e($vente->client->nom_complet ?? 'Client non renseigné'); ?></td>
                    <td><?php echo e($vente->date_vente->format('d/m/Y H:i')); ?></td>
                    <td class="font-bold"><?php echo e(number_format($vente->total_ttc, 0, ',', ' ')); ?> CFA</td>
                    <td><span class="badge badge-info"><?php echo e(ucfirst($vente->mode_paiement)); ?></span></td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?php echo e(route('ventes.show', $vente)); ?>" class="text-blue-600 hover:text-blue-800"><i class="fas fa-eye"></i></a>
                            <a href="<?php echo e(route('ventes.pdf', $vente)); ?>" class="text-red-600 hover:text-red-800"><i class="fas fa-file-pdf"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-shopping-cart text-4xl block mb-2"></i>
                        Aucune vente enregistrée.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($ventes->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/ventes/index.blade.php ENDPATH**/ ?>