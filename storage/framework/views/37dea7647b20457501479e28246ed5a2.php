

<?php $__env->startSection('page-title', 'Mon Profil'); ?>
<?php $__env->startSection('page-subtitle', 'Consultez vos informations personnelles'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?php echo e(Auth::user()->name); ?></h2>
    <p class="text-gray-600 dark:text-gray-400"><?php echo e(Auth::user()->email); ?></p>

    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Nom complet :</strong>
            <span class="text-gray-800 dark:text-gray-200"><?php echo e(Auth::user()->name); ?></span>
        </div>
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Email :</strong>
            <span class="text-gray-800 dark:text-gray-200"><?php echo e(Auth::user()->email); ?></span>
        </div>
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Téléphone :</strong>
            <span class="text-gray-800 dark:text-gray-200"><?php echo e(Auth::user()->telephone ?? 'Non renseigné'); ?></span>
        </div>
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Date d'inscription :</strong>
            <span class="text-gray-800 dark:text-gray-200"><?php echo e(Auth::user()->created_at->format('d/m/Y H:i')); ?></span>
        </div>
    </div>

    <div class="mt-6">
        <a href="<?php echo e(route('profile.edit')); ?>" class="btn-primary">
            <i class="fas fa-edit mr-2"></i> Modifier mon profil
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/profile/index.blade.php ENDPATH**/ ?>