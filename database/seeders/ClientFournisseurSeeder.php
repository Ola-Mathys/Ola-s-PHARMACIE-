<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Client;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\Hash;

class ClientFournisseurSeeder extends Seeder
{
    public function run()
    {
        // 1. Créer un client
        $client = Client::create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'email' => 'client@example.com',
            'telephone' => '0123456789',
            'adresse' => '12 rue de la Paix, Paris',
            'est_fidele' => true,
            'points_fidelite' => 150,
        ]);

        // 2. Créer un utilisateur client lié à ce client
        User::create([
            'name' => 'Jean Dupont',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'client_id' => $client->id,
        ]);

        // 3. Créer un fournisseur
        $fournisseur = Fournisseur::create([
            'nom' => 'Pharma Distribution',
            'contact' => 'M. Martin',
            'telephone' => '0987654321',
            'email' => 'fournisseur@example.com',
            'adresse' => '15 rue du Commerce, Lyon',
        ]);

        // 4. Créer un utilisateur fournisseur lié à ce fournisseur
        User::create([
            'name' => 'M. Martin',
            'email' => 'fournisseur@example.com',
            'password' => Hash::make('password'),
            'role' => 'fournisseur',
            'fournisseur_id' => $fournisseur->id,
        ]);
    }
}