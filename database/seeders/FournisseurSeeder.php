<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FournisseurSeeder extends Seeder
{
    public function run()
    {
        // Créer un fournisseur (fiche métier)
        $fournisseur = Fournisseur::firstOrCreate(
            ['email' => 'fournisseur@example.com'],
            [
                'nom' => 'Pharma Distribution',
                'contact' => 'M. Martin',
                'telephone' => '0987654321',
                'adresse' => '15 rue du Commerce, Lyon',
            ]
        );

        // Créer l'utilisateur fournisseur lié à ce fournisseur
        User::firstOrCreate(
            ['email' => 'fournisseur@example.com'],
            [
                'name' => 'M. Martin',
                'password' => Hash::make('password'),
                'role' => 'fournisseur',
                'fournisseur_id' => $fournisseur->id,
            ]
        );

        $this->command->info('✅ Compte fournisseur créé : fournisseur@example.com / password');
    }
}