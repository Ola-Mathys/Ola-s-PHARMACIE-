

<?php $__env->startSection('page-title', 'Commandes fournisseurs'); ?>
<?php $__env->startSection('page-subtitle', 'Gestion des réapprovisionnements'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold">Commandes</h2>
        <a href="<?php echo e(route('commandes.create')); ?>" class="btn-primary">
            <i class="fas fa-plus"></i> Nouvelle commande
        </a>
        <a href="<?php echo e(route('commandes.export.excel')); ?>" class="btn-success">
            <i class="fas fa-file-excel mr-2"></i> Exporter Excel
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert-success"><i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert-danger"><i class="fas fa-exclamation-circle mr-2"></i> <?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Fournisseur</th>
                    <th>Date</th>
                    <th>Total TTC</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-medium"><?php echo e($cmd->numero_commande); ?></td>
                    <td><?php echo e($cmd->fournisseur->nom); ?></td>
                    <td><?php echo e($cmd->date_commande->format('d/m/Y')); ?></td>
                    <td><?php echo e(number_format($cmd->total_ttc, 0, ',', ' ')); ?> CFA</td>
                    <td>
                        <span class="badge
                            <?php echo e($cmd->statut == 'recue' ? 'badge-success' : ''); ?>

                            <?php echo e($cmd->statut == 'en_attente' ? 'badge-warning' : ''); ?>

                            <?php echo e($cmd->statut == 'annulee' ? 'badge-danger' : ''); ?>">
                            <?php echo e(ucfirst($cmd->statut)); ?>

                        </span>
                    </td>
                    <td>
                        <a href="<?php echo e(route('commandes.show', $cmd)); ?>" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                        <?php if($cmd->statut == 'en_attente'): ?>
                            <form action="<?php echo e(route('commandes.recevoir', $cmd)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="text-green-600 hover:text-green-800" title="Recevoir">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </form>
                            <form action="<?php echo e(route('commandes.annuler', $cmd)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Annuler">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-truck-loading text-4xl block mb-2"></i>
                        Aucune commande.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($commandes->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/commandes/index.blade.php ENDPATH**/ ?>