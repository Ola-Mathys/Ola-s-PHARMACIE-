<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Medicament;
use App\Models\User;
use App\Notifications\StockAlertNotification;

class CheckStockNotifications extends Command
{
    protected $signature = 'stock:notifications';
    protected $description = 'Vérifie les stocks et crée des notifications';

    public function handle()
    {
        $stockFaible = Medicament::where('quantite_stock', '<=', 10)->get();
        $perimes = Medicament::where('date_peremption', '<', now())->get();

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            // Supprimer les anciennes notifications pour éviter les doublons
            $admin->notifications()->delete();

            foreach ($stockFaible as $med) {
                $admin->notify(new StockAlertNotification(
                    "Stock faible : {$med->nom} ({$med->quantite_stock} unités restantes)",
                    route('medicaments.edit', $med)
                ));
            }

            foreach ($perimes as $med) {
                $admin->notify(new StockAlertNotification(
                    "Périmé : {$med->nom} (périmé le {$med->date_peremption->format('d/m/Y')})",
                    route('medicaments.edit', $med)
                ));
            }
        }

        $this->info('Notifications créées.');
    }
}