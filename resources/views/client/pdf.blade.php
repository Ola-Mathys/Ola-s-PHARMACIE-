<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des clients</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #10b981; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #64748b; }
        .badge { padding: 2px 8px; border-radius: 12px; font-size: 11px; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <h1>👥 Liste des clients</h1>
    <p style="text-align: center;">Généré le {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Fidèle</th>
                <th>Points</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $c)
            <tr>
                <td>{{ $c->nom_complet }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->telephone }}</td>
                <td>
                    @if($c->est_fidele)
                        <span class="badge badge-success">✓ Oui</span>
                    @else
                        <span class="badge badge-warning">Non</span>
                    @endif
                </td>
                <td>{{ $c->points_fidelite }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Ola's PHARMACIE - Tous droits réservés</div>
</body>
</html>