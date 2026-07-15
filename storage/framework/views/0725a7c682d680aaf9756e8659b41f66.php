<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture <?php echo e($vente->numero_facture); ?></title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 20px;
            color: #1e293b;
        }
        .header .sub {
            color: #64748b;
            font-size: 14px;
        }
        .infos {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #3b82f6;
            color: white;
            padding: 8px;
            text-align: left;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .total {
            margin-top: 20px;
            text-align: right;
            font-size: 14px;
        }
        .total strong {
            font-size: 16px;
            color: #3b82f6;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 11px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo e(html_entity_decode(config('app.name'), ENT_QUOTES, 'UTF-8')); ?></h1>
        <div class="sub">Facture N° <?php echo e($vente->numero_facture); ?></div>
    </div>

    <div class="infos">
        <div><strong>Date :</strong> <?php echo e($vente->date_vente->format('d/m/Y H:i')); ?></div>
        <div><strong>Client :</strong> <?php echo e($vente->client->nom_complet ?? 'Non renseigné'); ?></div>
        <div><strong>Paiement :</strong> <?php echo e(ucfirst($vente->mode_paiement)); ?></div>
        <div><strong>Vendeur :</strong> <?php echo e($vente->user->name ?? ''); ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Médicament</th>
                <th style="text-align:right;">Qté</th>
                <th style="text-align:right;">Prix unitaire</th>
                <th style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $vente->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($detail->medicament->nom); ?></td>
                <td style="text-align:right;"><?php echo e($detail->quantite); ?></td>
                <td style="text-align:right;"><?php echo e(number_format($detail->prix_unitaire, 0, ',', ' ')); ?> CFA</td>
                <td style="text-align:right;"><?php echo e(number_format($detail->total, 0, ',', ' ')); ?> CFA</td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="total">
        Total HT : <?php echo e(number_format($vente->total_ht, 0, ',', ' ')); ?> CFA<br>
        TVA (18%) : <?php echo e(number_format($vente->tva, 0, ',', ' ')); ?> CFA<br>
        <strong>Total TTC : <?php echo e(number_format($vente->total_ttc, 0, ',', ' ')); ?> CFA</strong>
    </div>

    <div class="footer">
        Merci pour votre confiance !<br>
        <?php echo e(html_entity_decode(config('app.name'), ENT_QUOTES, 'UTF-8')); ?> - Tous droits réservés
    </div>
</body>
</html><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/ventes/pdf.blade.php ENDPATH**/ ?>