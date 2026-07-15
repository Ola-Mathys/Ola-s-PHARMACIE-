<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicament_id')->constrained('medicaments')->cascadeOnDelete();
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->nullOnDelete();
            $table->string('numero_lot');
            $table->date('date_fabrication')->nullable();
            $table->date('date_peremption');
            $table->integer('quantite_initiale');
            $table->integer('quantite_restante');
            $table->decimal('prix_achat_lot', 12, 2)->nullable();
            $table->timestamps();

            $table->index('date_peremption');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
