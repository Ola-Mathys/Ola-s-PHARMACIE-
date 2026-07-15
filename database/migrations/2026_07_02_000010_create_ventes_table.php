<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_facture')->unique();
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('set null');
            $table->date('date_vente');
            $table->decimal('total_ht', 10, 2);
            $table->decimal('tva', 10, 2)->default(0);
            $table->decimal('total_ttc', 10, 2);
            $table->enum('mode_paiement', ['especes', 'carte', 'mobile_money', 'cheque']);
            $table->text('commentaire')->nullable();
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ventes');
    }
};