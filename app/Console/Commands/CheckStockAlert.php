<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Medicament;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\StockAlertMail;

class CheckStockAlert extends Command
{
    protected $signature = 'stock:check';
    protected $description = 'Vérifie les stocks bas et périmés et envoie des alertes par email';

    public function handle()
    {
        $stockFaible = Medicament::where('quantite_stock', '<=', 10)->get();
        $perimes = Medicament::where('date_peremption', '<', now())->get();
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            if ($stockFaible->count() > 0) {
                Mail::to($admin->email)->send(new StockAlertMail($stockFaible, 'stock'));
                $this->info('Email stock envoyé à ' . $admin->email);
            }

            if ($perimes->count() > 0) {
                Mail::to($admin->email)->send(new StockAlertMail($perimes, 'peremption'));
                $this->info('Email péremption envoyé à ' . $admin->email);
            }
        }

        if ($stockFaible->count() === 0 && $perimes->count() === 0) {
            $this->info('Aucune alerte.');
        }
    }
}