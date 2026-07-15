

<?php $__env->startSection('page-title', 'Mon profil'); ?>
<?php $__env->startSection('page-subtitle', 'Modifier vos informations'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Profil client</h2>
    <p class="text-gray-600 dark:text-gray-400">Modifiez vos informations personnelles.</p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.client', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/client/profile.blade.php ENDPATH**/ ?>