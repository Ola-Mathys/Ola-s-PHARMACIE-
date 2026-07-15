<?php

namespace Database\Seeders;

use App\Models\Medicament;
use Illuminate\Database\Seeder;

class MedicamentSeeder extends Seeder
{
    public function run()
    {
        $medicaments = [
            // Antidouleurs
            [
                'code' => 'MED001',
                'nom' => 'Doliprane 1000mg',
                'categorie' => 'Antidouleur',
                'quantite_stock' => 150,
                'prix_achat' => 800,
                'prix_vente' => 1500,
                'date_peremption' => now()->addMonths(8),
                'description' => 'Comprimé contre la douleur et la fièvre',
            ],
            [
                'code' => 'MED002',
                'nom' => 'Paracétamol 500mg',
                'categorie' => 'Antidouleur',
                'quantite_stock' => 200,
                'prix_achat' => 400,
                'prix_vente' => 800,
                'date_peremption' => now()->addMonths(6),
                'description' => 'Traitement de la fièvre et des douleurs légères',
            ],
            [
                'code' => 'MED003',
                'nom' => 'Ibuprofène 400mg',
                'categorie' => 'Anti-inflammatoire',
                'quantite_stock' => 120,
                'prix_achat' => 900,
                'prix_vente' => 1800,
                'date_peremption' => now()->addMonths(10),
                'description' => 'Anti-inflammatoire non stéroïdien',
            ],
            [
                'code' => 'MED004',
                'nom' => 'Amoxicilline 500mg',
                'categorie' => 'Antibiotique',
                'quantite_stock' => 80,
                'prix_achat' => 1500,
                'prix_vente' => 3000,
                'date_peremption' => now()->addMonths(4),
                'description' => 'Antibiotique à large spectre',
            ],
            [
                'code' => 'MED005',
                'nom' => 'Azithromycine 250mg',
                'categorie' => 'Antibiotique',
                'quantite_stock' => 50,
                'prix_achat' => 2000,
                'prix_vente' => 4000,
                'date_peremption' => now()->addMonths(3),
                'description' => 'Traitement des infections respiratoires',
            ],
            [
                'code' => 'MED006',
                'nom' => 'Oméprazole 20mg',
                'categorie' => 'Gastro-entérologie',
                'quantite_stock' => 100,
                'prix_achat' => 600,
                'prix_vente' => 1200,
                'date_peremption' => now()->addMonths(9),
                'description' => 'Inhibiteur de la pompe à protons',
            ],
            [
                'code' => 'MED007',
                'nom' => 'Metformine 500mg',
                'categorie' => 'Diabète',
                'quantite_stock' => 60,
                'prix_achat' => 700,
                'prix_vente' => 1400,
                'date_peremption' => now()->addMonths(5),
                'description' => 'Antidiabétique oral',
            ],
            [
                'code' => 'MED008',
                'nom' => 'Losartan 50mg',
                'categorie' => 'Cardiologie',
                'quantite_stock' => 40,
                'prix_achat' => 800,
                'prix_vente' => 1600,
                'date_peremption' => now()->addMonths(2),
                'description' => 'Antihypertenseur',
            ],
            // Stock faible pour déclencher les alertes
            [
                'code' => 'MED009',
                'nom' => 'Vitamine C 1000mg',
                'categorie' => 'Vitamines',
                'quantite_stock' => 5,
                'prix_achat' => 300,
                'prix_vente' => 600,
                'date_peremption' => now()->addMonths(12),
                'description' => 'Complément vitaminique',
            ],
            [
                'code' => 'MED010',
                'nom' => 'Spasfon 80mg',
                'categorie' => 'Antispasmodique',
                'quantite_stock' => 3,
                'prix_achat' => 500,
                'prix_vente' => 1000,
                'date_peremption' => now()->addMonths(1),
                'description' => 'Traitement des spasmes digestifs',
            ],
        ];

        foreach ($medicaments as $medicament) {
            Medicament::create($medicament);
        }
    }
}