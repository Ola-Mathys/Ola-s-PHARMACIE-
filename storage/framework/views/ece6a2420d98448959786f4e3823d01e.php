

<?php $__env->startSection('page-title', 'Tableau de bord client'); ?>
<?php $__env->startSection('page-subtitle', 'Bienvenue sur votre espace client'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        Bienvenue, <?php echo e(Auth::user()->name); ?> !
    </h2>
    <p class="text-gray-600 dark:text-gray-400">
        Vous êtes connecté en tant que <strong>client</strong>.
    </p>
    <p class="text-gray-600 dark:text-gray-400 mt-2">
        Ici vous pourrez consulter vos commandes, vos factures et gérer votre profil.
    </p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.client', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/client/dashboard.blade.php ENDPATH**/ ?>