<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Notifications\StockAlertNotification;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        $user = User::first(); // Prend le premier utilisateur (vous)
        if ($user) {
            $user->notify(new StockAlertNotification('Test de notification : Stock faible pour Doliprane', '/medicaments'));
            $this->command->info('Notification de test créée pour ' . $user->email);
        } else {
            $this->command->error('Aucun utilisateur trouvé.');
        }
    }
}