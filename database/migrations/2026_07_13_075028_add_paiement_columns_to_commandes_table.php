<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->enum('statut_paiement', ['en_attente', 'paye', 'echec'])->default('en_attente')->after('statut');
            $table->timestamp('date_paiement')->nullable()->after('statut_paiement');
            $table->string('reference_paiement')->nullable()->after('date_paiement');
        });
    }

    public function down()
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn(['statut_paiement', 'date_paiement', 'reference_paiement']);
        });
    }
};