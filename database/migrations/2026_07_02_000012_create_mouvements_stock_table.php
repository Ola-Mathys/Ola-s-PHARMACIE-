<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicament_id')->constrained('medicaments')->cascadeOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('lots')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // entree_achat, sortie_vente, perte, peremption, ajustement_inventaire
            $table->enum('type_mouvement', [
                'entree_achat',
                'sortie_vente',
                'perte',
                'peremption',
                'ajustement_inventaire',
            ]);
            $table->integer('quantite'); // positif pour entrée, négatif pour sortie
            $table->integer('quantite_avant');
            $table->integer('quantite_apres');
            $table->text('motif')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
