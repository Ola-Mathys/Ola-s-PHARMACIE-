<?php

namespace Database\Seeders;

use App\Models\Vente;
use App\Models\VenteDetail;
use App\Models\Medicament;
use App\Models\Client;
use Illuminate\Database\Seeder;

class VenteSeeder extends Seeder
{
    public function run()
    {
        $clients = Client::all();
        $medicaments = Medicament::all();

        // Ventes sur les 12 derniers mois
        for ($i = 0; $i < 12; $i++) {
            $month = now()->subMonths($i);
            $nombreVentes = rand(3, 8);

            for ($j = 0; $j < $nombreVentes; $j++) {
                $client = $clients->random();
                $items = [];
                $total_ht = 0;
                $nbItems = rand(1, 4);

                for ($k = 0; $k < $nbItems; $k++) {
                    $medicament = $medicaments->random();
                    $quantite = rand(1, 5);
                    $prix = $medicament->prix_vente;
                    $total = $prix * $quantite;
                    $total_ht += $total;
                    $items[] = [
                        'medicament_id' => $medicament->id,
                        'quantite' => $quantite,
                        'prix_unitaire' => $prix,
                        'total' => $total,
                    ];
                }

                $tva = $total_ht * 0.18;
                $total_ttc = $total_ht + $tva;

                $modes = ['especes', 'carte', 'mobile_money', 'cheque'];

                $vente = Vente::create([
                    'numero_facture' => 'FACT-' . date('Ymd', strtotime($month)) . '-' . str_pad($j + 1, 4, '0', STR_PAD_LEFT),
                    'client_id' => $client->id,
                    'date_vente' => $month->addDays(rand(1, 28)),
                    'total_ht' => $total_ht,
                    'tva' => $tva,
                    'total_ttc' => $total_ttc,
                    'mode_paiement' => $modes[array_rand($modes)],
                    'commentaire' => 'Vente de test',
                    'user_id' => 1,
                ]);

                foreach ($items as $item) {
                    $item['vente_id'] = $vente->id;
                    VenteDetail::create($item);
                }
            }
        }

        // Ajouter une vente récente pour les graphiques
        $client = $clients->first();
        $medicament = $medicaments->first();

        $vente = Vente::create([
            'numero_facture' => 'FACT-' . date('Ymd') . '-' . str_pad(Vente::count() + 1, 4, '0', STR_PAD_LEFT),
            'client_id' => $client->id,
            'date_vente' => now(),
            'total_ht' => 20000,
            'tva' => 3600,
            'total_ttc' => 23600,
            'mode_paiement' => 'mobile_money',
            'commentaire' => 'Vente test récente',
            'user_id' => 1,
        ]);

        VenteDetail::create([
            'vente_id' => $vente->id,
            'medicament_id' => $medicament->id,
            'quantite' => 3,
            'prix_unitaire' => $medicament->prix_vente,
            'total' => $medicament->prix_vente * 3,
        ]);
    }
}