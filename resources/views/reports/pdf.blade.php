<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport mensuel</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
        .header h1 { color: #1e293b; }
        .header .sub { color: #64748b; font-size: 14px; }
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
        <h1>Ola's PHARMACIE</h1>
        <div class="sub">Rapport mensuel - {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</div>
    </div>

    <div class="infos">
        <div><strong>Période :</strong> {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</div>
        <div><strong>Nombre de ventes :</strong> {{ $totalVentes }}</div>
        <div><strong>Chiffre d'affaires :</strong> {{ number_format($totalCA, 0, ',', ' ') }} CFA</div>
    </div>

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
            @foreach($ventes as $vente)
            <tr>
                <td>{{ $vente->numero_facture }}</td>
                <td>{{ $vente->client->nom_complet ?? 'Non renseigné' }}</td>
                <td>{{ number_format($vente->total_ttc, 0, ',', ' ') }} CFA</td>
                <td>{{ $vente->date_vente->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <strong>Total du mois : {{ number_format($totalCA, 0, ',', ' ') }} CFA</strong>
    </div>

    <div class="footer">
        Généré le {{ now()->format('d/m/Y H:i') }}<br>
        Ola's PHARMACIE - Tous droits réservés
    </div>
</body>
</html>