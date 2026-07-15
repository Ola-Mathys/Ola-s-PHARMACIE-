<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Votre facture</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #0f172a; color: white; padding: 15px; text-align: center; }
        .content { padding: 20px; background: #f8fafc; border-radius: 8px; }
        .footer { text-align: center; margin-top: 20px; color: #64748b; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') }}</h1>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Merci pour votre achat. Vous trouverez ci-joint votre facture N° <strong>{{ $vente->numero_facture }}</strong>.</p>
            <p>Montant total : <strong>{{ number_format($vente->total_ttc, 0, ',', ' ') }} CFA</strong></p>
            <p>Date : {{ $vente->date_vente->format('d/m/Y H:i') }}</p>
            <p>Mode de paiement : {{ ucfirst($vente->mode_paiement) }}</p>
            <br>
            <p>Merci pour votre confiance !</p>
        </div>
        <div class="footer">
            {{ config('app.name') }} - Tous droits réservés
        </div>
    </div>
</body>
</html>