<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $commande->numero_commande }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
        .header h1 { color: #1e293b; }
        .infos { margin: 20px 0; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #3b82f6; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .total { margin-top: 20px; text-align: right; font-size: 16px; }
        .total strong { font-size: 18px; color: #3b82f6; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🧾 Ola's PHARMACIE</h1>
        <div class="sub">Facture N° {{ $commande->numero_commande }}</div>
    </div>

    <div class="infos">
        <div><strong>Date :</strong> {{ $commande->date_commande->format('d/m/Y H:i') }}</div>
        <div><strong>Client :</strong> {{ $commande->client->nom_complet ?? 'Non renseigné' }}</div>
    </div>

    <table>
        <thead>
            <tr><th>Médicament</th><th style="text-align:right;">Qté</th><th style="text-align:right;">Prix unitaire</th><th style="text-align:right;">Total</th></tr>
        </thead>
        <tbody>
            @foreach($commande->details as $detail)
            <tr>
                <td>{{ $detail->medicament->nom }}</td>
                <td style="text-align:right;">{{ $detail->quantite }}</td>
                <td style="text-align:right;">{{ number_format($detail->prix_unitaire, 0, ',', ' ') }} CFA</td>
                <td style="text-align:right;">{{ number_format($detail->total, 0, ',', ' ') }} CFA</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total HT : {{ number_format($commande->total_ht, 0, ',', ' ') }} CFA<br>
        TVA (18%) : {{ number_format($commande->tva, 0, ',', ' ') }} CFA<br>
        <strong>Total TTC : {{ number_format($commande->total_ttc, 0, ',', ' ') }} CFA</strong>
    </div>

    <div class="footer">
        Merci pour votre confiance !<br>
        Ola's PHARMACIE - Tous droits réservés
    </div>
</body>
</html>