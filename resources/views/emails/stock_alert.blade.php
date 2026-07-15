<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Alerte stock</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
        .header h1 { color: #1e293b; }
        .alert { padding: 15px; border-radius: 8px; margin: 20px 0; }
        .alert-danger { background: #fee2e2; border-left: 4px solid #ef4444; }
        .alert-warning { background: #fef3c7; border-left: 4px solid #f59e0b; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { background: #f1f5f9; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #e2e8f0; }
        .footer { margin-top: 30px; text-align: center; color: #94a3b8; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏥 Ola's PHARMACIE</h1>
            <p>{{ $type === 'stock' ? 'Alerte stock faible' : 'Alerte péremption' }}</p>
        </div>

        <div class="alert {{ $type === 'stock' ? 'alert-warning' : 'alert-danger' }}">
            <strong>Attention :</strong>
            {{ $type === 'stock' ? 'Certains médicaments ont un stock critique.' : 'Certains médicaments arrivent à péremption.' }}
        </div>

        <h3>Liste des médicaments concernés :</h3>
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>{{ $type === 'stock' ? 'Stock actuel' : 'Date de péremption' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicaments as $med)
                <tr>
                    <td>{{ $med->code }}</td>
                    <td><strong>{{ $med->nom }}</strong></td>
                    <td>
                        @if($type === 'stock')
                            {{ $med->quantite_stock }} unités
                        @else
                            {{ $med->date_peremption->format('d/m/Y') }}
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 20px;">
            <a href="{{ route('medicaments.index') }}" style="background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;">
                Voir les médicaments
            </a>
        </p>

        <div class="footer">
            Ola's PHARMACIE - Gestion de pharmacie professionnelle<br>
            Cet email a été généré automatiquement.
        </div>
    </div>
</body>
</html>