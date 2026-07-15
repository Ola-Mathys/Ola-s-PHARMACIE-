

<?php $__env->startSection('page-title', 'Gestion des clients'); ?>
<?php $__env->startSection('page-subtitle', 'Liste des clients enregistrés'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form action="<?php echo e(route('clients.search')); ?>" method="GET" class="flex items-center gap-2">
            <input type="text" name="q" placeholder="🔍 Rechercher..." value="<?php echo e(request('q')); ?>" class="w-64 px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="btn-primary">Filtrer</button>
        </form>
        <a href="<?php echo e(route('clients.create')); ?>" class="btn-primary"><i class="fas fa-plus"></i> Nouveau client</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert-success"><i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Fidèle</th>
                    <th>Points</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-medium"><?php echo e($client->nom_complet); ?></td>
                    <td><?php echo e($client->email); ?></td>
                    <td><?php echo e($client->telephone); ?></td>
                    <td>
                        <?php if($client->est_fidele): ?>
                            <span class="badge badge-success"><i class="fas fa-star"></i> Oui</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Non</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($client->points_fidelite); ?></td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?php echo e(route('clients.edit', $client)); ?>" class="text-blue-600 hover:text-blue-800" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('clients.destroy', $client)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce client ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-users text-4xl block mb-2"></i>
                        Aucun client enregistré.
                        <a href="<?php echo e(route('clients.create')); ?>" class="text-blue-600 hover:underline block mt-1">Ajoutez-en un !</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($clients->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/clients/index.blade.php ENDPATH**/ ?>