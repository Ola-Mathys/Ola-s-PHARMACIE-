

<?php $__env->startSection('page-title', 'Commandes fournisseurs'); ?>
<?php $__env->startSection('page-subtitle', 'Gestion des réapprovisionnements'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Commandes</h2>
        <a href="<?php echo e(route('client.commandes.create')); ?>" class="btn-primary"><i class="fas fa-plus"></i> Nouvelle commande</a>
    </div>

    <?php if($commandes->isEmpty()): ?>
        <p class="text-gray-500 dark:text-gray-400 text-center py-8">Aucune commande passée.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Date</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th>Actions</th>
                        <th>Paiement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cmd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($cmd->numero_commande); ?></td>
                        <td><?php echo e($cmd->date_commande->format('d/m/Y H:i')); ?></td>
                        <td><?php echo e(number_format($cmd->total_ttc, 0, ',', ' ')); ?> CFA</td>
                        <td>
                            <?php
                                $statutLabels = [
                                    'en_attente' => 'En attente',
                                    'validee' => 'Validée',
                                    'envoyee_fournisseur' => 'Envoyée au fournisseur',
                                    'livree' => 'Livrée',
                                    'annulee' => 'Annulée'
                                ];
                                $statutClasses = [
                                    'en_attente' => 'badge-warning',
                                    'validee' => 'badge-info',
                                    'envoyee_fournisseur' => 'badge-info',
                                    'livree' => 'badge-success',
                                    'annulee' => 'badge-danger'
                                ];
                            ?>
                            <span class="badge <?php echo e($statutClasses[$cmd->statut] ?? 'badge-secondary'); ?>">
                                <?php echo e($statutLabels[$cmd->statut] ?? ucfirst($cmd->statut)); ?>

                            </span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('client.commandes.show', $cmd)); ?>" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                        <td>
                            <?php if($cmd->statut_paiement == 'paye'): ?>
                                <span class="badge badge-success">Payé</span>
                        <?php else: ?>
                            <span class="badge badge-warning">En attente</span>
                            <a href="<?php echo e(route('client.commandes.paiement', $cmd)); ?>" class="btn-primary text-xs ml-2">Payer</a>
                        <?php endif; ?>
                    </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.client', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/client/commandes/index.blade.php ENDPATH**/ ?>