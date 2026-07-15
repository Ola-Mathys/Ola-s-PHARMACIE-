<?php

namespace App\Exports;

use App\Models\Vente;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VentesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Vente::with(['client', 'user'])->get();
    }

    public function headings(): array
    {
        return ['Facture', 'Client', 'Date', 'Total HT', 'TVA', 'Total TTC', 'Paiement', 'Vendeur'];
    }

    public function map($vente): array
    {
        return [
            $vente->numero_facture,
            $vente->client->nom_complet ?? 'Client non renseigné',
            $vente->date_vente->format('d/m/Y H:i'),
            number_format($vente->total_ht, 2, ',', ' '),
            number_format($vente->tva, 2, ',', ' '),
            number_format($vente->total_ttc, 2, ',', ' '),
            $vente->mode_paiement,
            $vente->user->name ?? '',
        ];
    }
}