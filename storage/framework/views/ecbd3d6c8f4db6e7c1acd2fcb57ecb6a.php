

<?php $__env->startSection('page-title', 'Commandes clients'); ?>
<?php $__env->startSection('page-subtitle', 'Gestion des commandes passées par les clients'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Liste des commandes</h2>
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
                    <th>Client</th>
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
                    <td><?php echo e($cmd->client->nom_complet ?? 'Client inconnu'); ?></td>
                    <td><?php echo e($cmd->date_commande->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e(number_format($cmd->total_ttc, 0, ',', ' ')); ?> CFA</td>
                    <td>
                        <span class="badge 
                            <?php echo e($cmd->statut == 'en_attente' ? 'badge-warning' : ''); ?>

                            <?php echo e($cmd->statut == 'validee' ? 'badge-info' : ''); ?>

                            <?php echo e($cmd->statut == 'envoyee_fournisseur' ? 'badge-info' : ''); ?>

                            <?php echo e($cmd->statut == 'livree' ? 'badge-success' : ''); ?>

                            <?php echo e($cmd->statut == 'annulee' ? 'badge-danger' : ''); ?>">
                            <?php echo e(ucfirst(str_replace('_', ' ', $cmd->statut))); ?>

                        </span>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.commandes.show', $cmd)); ?>" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-shopping-cart text-4xl block mb-2"></i>
                        Aucune commande client.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($commandes->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/admin/commandes/index.blade.php ENDPATH**/ ?>