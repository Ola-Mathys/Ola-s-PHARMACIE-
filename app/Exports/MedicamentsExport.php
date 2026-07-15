<?php

namespace App\Exports;

use App\Models\Medicament;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MedicamentsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Medicament::all();
    }

    public function headings(): array
    {
        return [
            'ID', 'Code', 'Nom', 'Catégorie', 'Stock',
            'Prix achat', 'Prix vente', 'Péremption', 'Fournisseur'
        ];
    }

    public function map($medicament): array
    {
        return [
            $medicament->id,
            $medicament->code,
            $medicament->nom,
            $medicament->categorie,
            $medicament->quantite_stock,
            $medicament->prix_achat,
            $medicament->prix_vente,
            $medicament->date_peremption->format('d/m/Y'),
            $medicament->fournisseur->nom ?? '',
        ];
    }
}