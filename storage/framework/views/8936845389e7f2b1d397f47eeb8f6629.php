

<?php $__env->startSection('page-title', 'Paiement de la commande'); ?>
<?php $__env->startSection('page-subtitle', 'Commande N° ' . $commande->numero_commande); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-2xl mx-auto">
    <div class="text-center">
        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">Montant à payer : <?php echo e(number_format($commande->total_ttc, 0, ',', ' ')); ?> CFA</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Choisissez votre mode de paiement</p>
    </div>

    <form action="<?php echo e(route('client.commandes.effectuerPaiement', $commande)); ?>" method="POST" class="mt-6">
        <?php echo csrf_field(); ?>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <input type="radio" name="mode_paiement" id="carte" value="carte" required>
                <label for="carte" class="ml-2 text-gray-700 dark:text-gray-300">Carte bancaire</label>
            </div>
            <div>
                <input type="radio" name="mode_paiement" id="mobile_money" value="mobile_money" required>
                <label for="mobile_money" class="ml-2 text-gray-700 dark:text-gray-300">Mobile Money</label>
            </div>
        </div>

        <div class="mt-6 flex gap-4">
            <button type="submit" class="btn-success w-full">
                <i class="fas fa-check mr-2"></i> Payer maintenant
            </button>
            <a href="<?php echo e(route('client.commandes.show', $commande)); ?>" class="btn-outline w-full text-center">Annuler</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.client', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/client/commandes/paiement.blade.php ENDPATH**/ ?>