<?php $__env->startSection('page-title', 'Tableau de bord'); ?>
<?php $__env->startSection('page-subtitle', 'Vue d\'ensemble de votre pharmacie'); ?>

<?php $__env->startSection('content'); ?>

<!-- =========================== -->
<!-- STATISTIQUES EN CARTES -->
<!-- =========================== -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card blue">
        <div class="flex items-center justify-between">
            <div>
                <div class="number"><?php echo e($totalMedicaments ?? 0); ?></div>
                <div class="label">Médicaments</div>
            </div>
            <div class="icon bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                <i class="fas fa-pills text-xl"></i>
            </div>
        </div>
    </div>
    <div class="stat-card green">
        <div class="flex items-center justify-between">
            <div>
                <div class="number"><?php echo e($totalClients ?? 0); ?></div>
                <div class="label">Clients</div>
            </div>
            <div class="icon bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400">
                <i class="fas fa-users text-xl"></i>
            </div>
        </div>
    </div>
    <div class="stat-card purple">
        <div class="flex items-center justify-between">
            <div>
                <div class="number"><?php echo e(number_format($ventesAujourdhui ?? 0, 0, ',', ' ')); ?> CFA</div>
                <div class="label">Ventes aujourd'hui</div>
            </div>
            <div class="icon bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400">
                <i class="fas fa-shopping-cart text-xl"></i>
            </div>
        </div>
    </div>
    <div class="stat-card red">
        <div class="flex items-center justify-between">
            <div>
                <div class="number text-red-600 dark:text-red-400"><?php echo e(($stockFaible ?? 0) + ($perimes ?? 0)); ?></div>
                <div class="label">Alertes</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">
                    <span class="text-yellow-600 dark:text-yellow-400"><?php echo e($stockFaible ?? 0); ?></span> stock faible,
                    <span class="text-red-600 dark:text-red-400"><?php echo e($perimes ?? 0); ?></span> périmés
                </div>
            </div>
            <div class="icon bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- =========================== -->
<!-- MÉTRIQUES FINANCIÈRES -->
<!-- =========================== -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="card">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Chiffre d'affaires total</div>
                <div class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?php echo e(number_format($caTotal ?? 0, 0, ',', ' ')); ?> CFA</div>
            </div>
            <i class="fas fa-chart-pie text-3xl text-blue-500 dark:text-blue-400 opacity-50"></i>
        </div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Marge brute estimée</div>
                <div class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?php echo e(number_format($margeBrute ?? 0, 0, ',', ' ')); ?> CFA</div>
            </div>
            <i class="fas fa-coins text-3xl text-green-500 dark:text-green-400 opacity-50"></i>
        </div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Ventes totales</div>
                <div class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?php echo e($totalVentes ?? 0); ?></div>
            </div>
            <i class="fas fa-receipt text-3xl text-purple-500 dark:text-purple-400 opacity-50"></i>
        </div>
    </div>
</div>

<!-- =========================== -->
<!-- GRAPHIQUES PRINCIPAUX -->
<!-- =========================== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="card">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            <i class="fas fa-chart-line text-blue-600 dark:text-blue-400 mr-2"></i> Ventes 7 derniers jours
        </h3>
        <canvas id="ventesChart" height="200"></canvas>
    </div>

    <div class="card">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            <i class="fas fa-trophy text-yellow-500 dark:text-yellow-400 mr-2"></i> Top médicaments
        </h3>
        <?php $__empty_1 = true; $__currentLoopData = $topMedicaments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center justify-between py-2 border-b dark:border-gray-700 last:border-0">
            <div>
                <p class="font-medium text-gray-800 dark:text-gray-200"><?php echo e($item->nom); ?></p>
                <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($item->total_vendu); ?> vendus</p>
            </div>
            <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-blue-600 dark:bg-blue-500 rounded-full h-2" style="width: <?php echo e(min(($item->total_vendu / $topMedicaments->first()->total_vendu) * 100, 100)); ?>%"></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500 dark:text-gray-400 text-center py-4">Aucune vente enregistrée</p>
        <?php endif; ?>
    </div>
</div>

<!-- =========================== -->
<!-- GRAPHIQUES SUPPLÉMENTAIRES -->
<!-- =========================== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="card">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            <i class="fas fa-calendar-alt text-blue-600 dark:text-blue-400 mr-2"></i> Ventes par mois
        </h3>
        <canvas id="ventesMoisChart" height="200"></canvas>
    </div>

    <div class="card">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            <i class="fas fa-chart-pie text-green-600 dark:text-green-400 mr-2"></i> Répartition par catégorie
        </h3>
        <canvas id="categorieChart" height="200"></canvas>
    </div>
</div>

<!-- =========================== -->
<!-- ALERTES ET DERNIÈRES VENTES -->
<!-- =========================== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            <i class="fas fa-bell text-yellow-500 dark:text-yellow-400 mr-2"></i> Alertes
        </h3>
        <?php $__empty_1 = true; $__currentLoopData = $alertes ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alerte): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition">
            <div class="w-2 h-2 rounded-full <?php echo e($alerte->date_peremption < now() ? 'bg-red-500' : 'bg-yellow-500'); ?>"></div>
            <div class="flex-1">
                <p class="font-medium text-gray-800 dark:text-gray-200"><?php echo e($alerte->nom); ?></p>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    <?php if($alerte->date_peremption < now()): ?>
                        ⚠️ Périmé depuis le <?php echo e($alerte->date_peremption->format('d/m/Y')); ?>

                    <?php else: ?>
                        ⚠️ Stock faible : <?php echo e($alerte->quantite_stock); ?> unités
                    <?php endif; ?>
                </p>
            </div>
            <a href="<?php echo e(route('medicaments.edit', $alerte)); ?>" class="text-blue-600 dark:text-blue-400 text-sm hover:text-blue-800 dark:hover:text-blue-300">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500 dark:text-gray-400 text-center py-4">
            <i class="fas fa-check-circle text-green-500 dark:text-green-400 mr-2"></i>Aucune alerte
        </p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            <i class="fas fa-clock text-blue-600 dark:text-blue-400 mr-2"></i> Dernières ventes
        </h3>
        <?php $__empty_1 = true; $__currentLoopData = $recentVentes ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center justify-between py-2 border-b dark:border-gray-700 last:border-0">
            <div>
                <p class="font-medium text-gray-800 dark:text-gray-200"><?php echo e($vente->numero_facture); ?></p>
                <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($vente->client->nom_complet ?? 'Client non renseigné'); ?></p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-800 dark:text-gray-200"><?php echo e(number_format($vente->total_ttc, 0, ',', ' ')); ?> CFA</p>
                <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($vente->created_at->format('d/m/Y H:i')); ?></p>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500 dark:text-gray-400 text-center py-4">Aucune vente enregistrée</p>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // 1️⃣ Graphique des ventes 7 derniers jours (ligne)
        const ctx1 = document.getElementById('ventesChart')?.getContext('2d');
        if (ctx1) {
            const labels1 = <?php echo json_encode($dates ?? [], 15, 512) ?>;
            const data1 = <?php echo json_encode($totaux ?? [], 15, 512) ?>;
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: labels1,
                    datasets: [{
                        label: 'Ventes (CFA)',
                        data: data1,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.08)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: 'white',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString() + ' CFA';
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2️⃣ Graphique des ventes par mois (barres)
        const ctx2 = document.getElementById('ventesMoisChart')?.getContext('2d');
        if (ctx2) {
            const labels2 = <?php echo json_encode($moisLabels ?? [], 15, 512) ?>;
            const data2 = <?php echo json_encode($moisTotaux ?? [], 15, 512) ?>;
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: labels2,
                    datasets: [{
                        label: 'Ventes (CFA)',
                        data: data2,
                        backgroundColor: 'rgba(59, 130, 246, 0.5)',
                        borderColor: '#3b82f6',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString() + ' CFA';
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3️⃣ Graphique des catégories (camembert)
        const ctx3 = document.getElementById('categorieChart')?.getContext('2d');
        if (ctx3) {
            const labels3 = <?php echo json_encode($categorieLabels ?? [], 15, 512) ?>;
            const data3 = <?php echo json_encode($categorieCounts ?? [], 15, 512) ?>;
            new Chart(ctx3, {
                type: 'doughnut',
                data: {
                    labels: labels3,
                    datasets: [{
                        data: data3,
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: document.documentElement.classList.contains('dark') ? '#e2e8f0' : '#1e293b' } }
                    }
                }
            });
        }

    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/dashboard.blade.php ENDPATH**/ ?>