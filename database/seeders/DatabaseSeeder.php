<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            MedicamentSeeder::class,
            ClientSeeder::class,
            VenteSeeder::class,
            ClientFournisseurSeeder::class,
        ]);
    }
}