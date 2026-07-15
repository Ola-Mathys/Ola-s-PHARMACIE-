

<?php $__env->startSection('page-title', 'Rapports'); ?>
<?php $__env->startSection('page-subtitle', 'Bilan mensuel et annuel'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <form method="GET" class="flex flex-wrap gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium">Mois</label>
            <select name="month" class="px-4 py-2 border rounded-xl">
                <?php for($i = 1; $i <= 12; $i++): ?>
                    <option value="<?php echo e($i); ?>" <?php echo e($i == $month ? 'selected' : ''); ?>>
                        <?php echo e(date('F', mktime(0, 0, 0, $i, 1))); ?>

                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Année</label>
            <select name="year" class="px-4 py-2 border rounded-xl">
                <?php for($y = 2020; $y <= date('Y'); $y++): ?>
                    <option value="<?php echo e($y); ?>" <?php echo e($y == $year ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary">
                <i class="fas fa-filter mr-2"></i> Filtrer
            </button>
            <a href="<?php echo e(route('reports.index')); ?>" class="btn-outline">
                <i class="fas fa-undo mr-2"></i> Réinitialiser
            </a>
        </div>
        <div class="flex items-end">
            <a href="<?php echo e(route('reports.export.pdf', ['year' => $year, 'month' => $month])); ?>" class="btn-danger">
                <i class="fas fa-file-pdf mr-2"></i> Exporter PDF
            </a>
        </div>
    </form>

    <!-- Indicateurs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-blue-100 dark:bg-blue-900/30 p-4 rounded-xl">
            <p class="text-sm text-gray-600 dark:text-gray-400">Chiffre d'affaires</p>
            <p class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                <?php echo e(number_format($totalCA, 0, ',', ' ')); ?> CFA
            </p>
        </div>
        <div class="bg-green-100 dark:bg-green-900/30 p-4 rounded-xl">
            <p class="text-sm text-gray-600 dark:text-gray-400">Nombre de ventes</p>
            <p class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?php echo e($totalVentes); ?></p>
        </div>
    </div>

    <!-- Liste des ventes -->
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Facture</th>
                    <th>Client</th>
                    <th>Total TTC</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $ventes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-medium"><?php echo e($vente->numero_facture); ?></td>
                    <td><?php echo e($vente->client->nom_complet ?? 'Non renseigné'); ?></td>
                    <td><?php echo e(number_format($vente->total_ttc, 0, ',', ' ')); ?> CFA</td>
                    <td><?php echo e($vente->date_vente->format('d/m/Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="text-center py-8 text-gray-500">
                        <i class="fas fa-chart-bar text-4xl block mb-2"></i>
                        Aucune vente pour cette période.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/reports/index.blade.php ENDPATH**/ ?>