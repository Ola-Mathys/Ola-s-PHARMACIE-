<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des médicaments</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #3b82f6; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <h1>📋 Liste des médicaments</h1>
    <p style="text-align: center;">Généré le {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Stock</th>
                <th>Prix vente (CFA)</th>
                <th>Péremption</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicaments as $med)
            <tr>
                <td>{{ $med->code }}</td>
                <td>{{ $med->nom }}</td>
                <td>{{ $med->categorie }}</td>
                <td>{{ $med->quantite_stock }}</td>
                <td>{{ number_format($med->prix_vente, 0, ',', ' ') }}</td>
                <td>{{ $med->date_peremption->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Ola's PHARMACIE - Tous droits réservés</div>
</body>
</html>