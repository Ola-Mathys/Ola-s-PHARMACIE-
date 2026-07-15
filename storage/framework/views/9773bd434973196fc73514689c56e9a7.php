

<?php $__env->startSection('page-title', 'Détail de la commande'); ?>
<?php $__env->startSection('page-subtitle', 'Commande N° ' . $commande->numero_commande); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-2xl mx-auto">
    <div class="grid grid-cols-2 gap-4">
        <div><strong>N° Commande :</strong> <?php echo e($commande->numero_commande); ?></div>
        <div><strong>Date :</strong> <?php echo e($commande->date_commande->format('d/m/Y H:i')); ?></div>
        <div><strong>Statut :</strong>
            <span class="badge 
                <?php echo e($commande->statut == 'recue' ? 'badge-success' : ''); ?>

                <?php echo e($commande->statut == 'en_attente' ? 'badge-warning' : ''); ?>

                <?php echo e($commande->statut == 'annulee' ? 'badge-danger' : ''); ?>">
                <?php echo e(ucfirst($commande->statut)); ?>

            </span>
        </div>
        <div><strong>Total TTC :</strong> <?php echo e(number_format($commande->total_ttc, 0, ',', ' ')); ?> CFA</div>
    </div>

    <hr class="my-4">

    <h3 class="text-lg font-semibold">Articles</h3>
    <table class="mt-2">
        <thead>
            <tr>
                <th>Médicament</th>
                <th>Qté</th>
                <th>Prix unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $commande->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($detail->medicament->nom); ?></td>
                <td><?php echo e($detail->quantite); ?></td>
                <td><?php echo e(number_format($detail->prix_unitaire, 0, ',', ' ')); ?> CFA</td>
                <td><?php echo e(number_format($detail->total, 0, ',', ' ')); ?> CFA</td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="mt-4">
        <a href="<?php echo e(route('client.commandes.index')); ?>" class="btn-outline"><i class="fas fa-arrow-left mr-2"></i> Retour</a>
    </div>
    <div class="mt-4">
        <?php if($commande->statut_paiement == 'paye'): ?>
            <span class="badge badge-success">Payé le <?php echo e(\Carbon\Carbon::parse($commande->date_commande)->format('d/m/Y H:i')); ?></span>
            <p>Référence : <?php echo e($commande->reference_paiement); ?></p>
        <?php else: ?>
            <a href="<?php echo e(route('client.commandes.paiement', $commande)); ?>" class="btn-success">
                <i class="fas fa-credit-card mr-2"></i> Payer maintenant
            </a>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.client', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/client/commandes/show.blade.php ENDPATH**/ ?>