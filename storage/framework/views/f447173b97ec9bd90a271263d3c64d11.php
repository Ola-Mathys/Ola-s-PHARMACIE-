

<?php $__env->startSection('page-title', 'Gestion des fournisseurs'); ?>
<?php $__env->startSection('page-subtitle', 'Liste des fournisseurs'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Fournisseurs</h2>
        <a href="<?php echo e(route('fournisseurs.create')); ?>" class="btn-primary"><i class="fas fa-plus"></i> Nouveau fournisseur</a>
    </div>

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Contact</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $fournisseurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-medium"><?php echo e($f->nom); ?></td>
                    <td><?php echo e($f->contact); ?></td>
                    <td><?php echo e($f->telephone); ?></td>
                    <td><?php echo e($f->email); ?></td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?php echo e(route('fournisseurs.edit', $f)); ?>" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></a>
                            <form action="<?php echo e(route('fournisseurs.destroy', $f)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce fournisseur ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        <i class="fas fa-truck text-4xl block mb-2"></i>
                        Aucun fournisseur enregistré.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($fournisseurs->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/fournisseurs/index.blade.php ENDPATH**/ ?>