<?php

namespace App\Exports;

use App\Models\Commande;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CommandesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Commande::with(['fournisseur', 'user'])->get();
    }

    public function headings(): array
    {
        return [
            'N° Commande',
            'Fournisseur',
            'Date Commande',
            'Total HT',
            'TVA',
            'Total TTC',
            'Statut',
            'Créé par',
            'Date de création',
        ];
    }

    public function map($commande): array
    {
        return [
            $commande->numero_commande,
            $commande->fournisseur->nom,
            $commande->date_commande->format('d/m/Y'),
            number_format($commande->total_ht, 2, ',', ' '),
            number_format($commande->tva, 2, ',', ' '),
            number_format($commande->total_ttc, 2, ',', ' '),
            ucfirst($commande->statut),
            $commande->user->name,
            $commande->created_at->format('d/m/Y H:i'),
        ];
    }
}