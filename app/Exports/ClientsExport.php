<?php

namespace App\Exports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClientsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Client::all();
    }

    public function headings(): array
    {
        return ['ID', 'Nom', 'Prénom', 'Email', 'Téléphone', 'Adresse', 'Fidèle', 'Points'];
    }

    public function map($client): array
    {
        return [
            $client->id,
            $client->nom,
            $client->prenom,
            $client->email,
            $client->telephone,
            $client->adresse,
            $client->est_fidele ? 'Oui' : 'Non',
            $client->points_fidelite,
        ];
    }
}