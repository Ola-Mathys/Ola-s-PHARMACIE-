

<?php $__env->startSection('page-title', 'Détail de la vente'); ?>
<?php $__env->startSection('page-subtitle', 'Facture N° ' . $vente->numero_facture); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col items-center justify-center min-h-[calc(100vh-200px)]">
    
    <!-- Ticket (sans en-tête, pour éviter le doublon) -->
    <div id="ticket-content" class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg max-w-sm w-full">
        
        <!-- Date & Client (directement, sans répéter le nom de la pharmacie) -->
        <div class="text-xs font-mono text-gray-600 dark:text-gray-400 my-2 leading-relaxed">
            <div><strong>Date :</strong> <?php echo e($vente->date_vente->format('d/m/Y H:i')); ?></div>
            <div><strong>Client :</strong> <?php echo e($vente->client->nom_complet ?? 'Non renseigné'); ?></div>
            <div><strong>Paiement :</strong> <?php echo e(ucfirst($vente->mode_paiement)); ?></div>
        </div>

        <!-- Séparateur -->
        <div class="border-t border-dashed border-gray-400 dark:border-gray-500 my-2"></div>

        <!-- Articles -->
        <div class="text-xs font-mono text-gray-800 dark:text-gray-200">
            <div class="flex justify-between font-bold border-b border-gray-300 dark:border-gray-600 pb-1 mb-1">
                <span>Article</span>
                <span>Qté</span>
                <span>Prix</span>
                <span>Total</span>
            </div>
            <?php $__currentLoopData = $vente->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex justify-between py-0.5">
                <span class="truncate max-w-[100px]"><?php echo e($detail->medicament->nom); ?></span>
                <span class="text-center w-8"><?php echo e($detail->quantite); ?></span>
                <span class="text-right w-16"><?php echo e(number_format($detail->prix_unitaire, 0, ',', ' ')); ?></span>
                <span class="text-right w-20"><?php echo e(number_format($detail->total, 0, ',', ' ')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Séparateur -->
        <div class="border-t border-dashed border-gray-400 dark:border-gray-500 my-2"></div>

        <!-- Totaux -->
        <div class="text-xs font-mono text-gray-800 dark:text-gray-200">
            <div class="flex justify-between">
                <span>Total HT</span>
                <span><?php echo e(number_format($vente->total_ht, 0, ',', ' ')); ?> CFA</span>
            </div>
            <div class="flex justify-between">
                <span>TVA (18%)</span>
                <span><?php echo e(number_format($vente->tva, 0, ',', ' ')); ?> CFA</span>
            </div>
            <div class="flex justify-between text-base font-bold border-t border-gray-300 dark:border-gray-600 pt-1 mt-1">
                <span>TOTAL TTC</span>
                <span><?php echo e(number_format($vente->total_ttc, 0, ',', ' ')); ?> CFA</span>
            </div>
        </div>

        <!-- QR Code -->
        <div class="text-center mt-4">
            <?php echo QrCode::size(80)->generate($vente->numero_facture); ?>

            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Scannez pour vérifier</p>
        </div>

        <!-- Pied de ticket -->
        <div class="text-center text-xs text-gray-400 dark:text-gray-500 border-t border-gray-300 dark:border-gray-600 pt-2 mt-3">
            Merci pour votre confiance !<br>
            <?php echo e(config('app.name')); ?> - Tous droits réservés
        </div>
    </div>

    <!-- Boutons (non imprimés) -->
    <div class="mt-6 flex flex-wrap justify-center gap-3 no-print">
        <a href="<?php echo e(route('ventes.index')); ?>" class="btn-primary"><i class="fas fa-arrow-left mr-2"></i> Retour</a>
        <button onclick="imprimerTicket()" class="btn-success"><i class="fas fa-print mr-2"></i> Imprimer le ticket</button>
        <a href="<?php echo e(route('ventes.pdf', $vente)); ?>" class="btn-danger"><i class="fas fa-file-pdf mr-2"></i> Télécharger PDF</a>
        <a href="<?php echo e(route('ventes.email', $vente)); ?>" class="btn-primary"><i class="fas fa-envelope mr-2"></i> Envoyer par email</a>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function imprimerTicket() {
        window.print();
    }
</script>
<?php $__env->stopPush(); ?>

<style>
    @media print {
        body * { visibility: hidden; }
        #ticket-content, #ticket-content * { visibility: visible; }
        #ticket-content {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            max-width: 280px;
            width: 100%;
            padding: 20px;
            background: white !important;
            color: black !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }
        .no-print, .sidebar, .top-bar, .content > .alert-success, .content > .alert-danger {
            display: none !important;
        }
        .main-content { margin: 0 !important; padding: 0 !important; }
        .content { padding: 0 !important; }
        body { background: white !important; }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/ventes/show.blade.php ENDPATH**/ ?>