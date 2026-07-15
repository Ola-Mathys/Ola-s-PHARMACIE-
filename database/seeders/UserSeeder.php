<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Supprimer l'ancien utilisateur s'il existe (pour éviter les doublons)
        User::where('email', 'olarewadjouawatif9@gmail.com')->delete();

        User::create([
            'name' => 'MATHYS Ola',
            'email' => 'olarewadjouawatif9@gmail.com',
            'password' => Hash::make('olamathys18'),
            'telephone' => '0142339650',
            'photo' => null,
            'admin'=> 'admin',
        ]);
    }
}