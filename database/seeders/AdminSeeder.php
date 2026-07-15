<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pharmacie.bj'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('Admin@2026'),
                'role' => 'admin',
                'actif' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Compte admin créé : admin@pharmacie.bj / Admin@2026');
    }
}
