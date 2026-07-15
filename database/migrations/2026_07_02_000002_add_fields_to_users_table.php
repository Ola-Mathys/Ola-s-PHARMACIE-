<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telephone')->nullable()->after('email');
            // admin | pharmacien | vendeur | gestionnaire_stock
            $table->enum('role', ['admin', 'pharmacien', 'vendeur', 'gestionnaire_stock'])
                  ->default('vendeur')
                  ->after('telephone');
            $table->boolean('actif')->default(true)->after('role');
            $table->string('photo')->nullable()->after('actif');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telephone', 'role', 'actif', 'photo']);
        });
    }
};
