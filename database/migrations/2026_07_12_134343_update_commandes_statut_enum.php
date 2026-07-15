<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modifier la colonne statut pour accepter les nouvelles valeurs
        DB::statement("ALTER TABLE commandes MODIFY statut ENUM('en_attente', 'validee', 'envoyee_fournisseur', 'livree', 'annulee') DEFAULT 'en_attente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE commandes MODIFY statut ENUM('en_attente', 'recue', 'annulee') DEFAULT 'en_attente'");
    }
};