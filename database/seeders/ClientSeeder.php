<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run()
    {
        $clients = [
            [
                'nom' => 'Kouadio',
                'prenom' => 'Jean',
                'email' => 'jean.kouadio@email.com',
                'telephone' => '0102030405',
                'adresse' => 'Abidjan, Cocody',
                'date_naissance' => '1990-05-15',
                'est_fidele' => true,
                'points_fidelite' => 150,
            ],
            [
                'nom' => 'Konan',
                'prenom' => 'Marie',
                'email' => 'marie.konan@email.com',
                'telephone' => '0607080910',
                'adresse' => 'Abidjan, Plateau',
                'date_naissance' => '1985-10-20',
                'est_fidele' => false,
                'points_fidelite' => 0,
            ],
            [
                'nom' => 'Traoré',
                'prenom' => 'Amadou',
                'email' => 'amadou.traore@email.com',
                'telephone' => '0708091011',
                'adresse' => 'Abidjan, Yopougon',
                'date_naissance' => '1982-03-10',
                'est_fidele' => true,
                'points_fidelite' => 320,
            ],
            [
                'nom' => 'Diallo',
                'prenom' => 'Fatou',
                'email' => 'fatou.diallo@email.com',
                'telephone' => '0405060708',
                'adresse' => 'Abidjan, Marcory',
                'date_naissance' => '1995-08-25',
                'est_fidele' => false,
                'points_fidelite' => 0,
            ],
            [
                'nom' => 'Bamba',
                'prenom' => 'David',
                'email' => 'david.bamba@email.com',
                'telephone' => '0809101112',
                'adresse' => 'Abidjan, Treichville',
                'date_naissance' => '1988-12-01',
                'est_fidele' => true,
                'points_fidelite' => 210,
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}