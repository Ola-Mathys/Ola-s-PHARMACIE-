<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $vente->numero_facture }}</title>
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
        <h1>{{ html_entity_decode(config('app.name'), ENT_QUOTES, 'UTF-8') }}</h1>
        <div class="sub">Facture N° {{ $vente->numero_facture }}</div>
    </div>

    <div class="infos">
        <div><strong>Date :</strong> {{ $vente->date_vente->format('d/m/Y H:i') }}</div>
        <div><strong>Client :</strong> {{ $vente->client->nom_complet ?? 'Non renseigné' }}</div>
        <div><strong>Paiement :</strong> {{ ucfirst($vente->mode_paiement) }}</div>
        <div><strong>Vendeur :</strong> {{ $vente->user->name ?? '' }}</div>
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
            @foreach($vente->details as $detail)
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
        Total HT : {{ number_format($vente->total_ht, 0, ',', ' ') }} CFA<br>
        TVA (18%) : {{ number_format($vente->tva, 0, ',', ' ') }} CFA<br>
        <strong>Total TTC : {{ number_format($vente->total_ttc, 0, ',', ' ') }} CFA</strong>
    </div>

    <div class="footer">
        Merci pour votre confiance !<br>
        {{ html_entity_decode(config('app.name'), ENT_QUOTES, 'UTF-8') }} - Tous droits réservés
    </div>
</body>
</html>