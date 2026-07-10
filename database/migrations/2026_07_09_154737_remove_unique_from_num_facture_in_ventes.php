<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            // Supprimer la contrainte unique sur num_facture
            $table->dropUnique(['num_facture']);
        });
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            // Restaurer la contrainte unique
            $table->unique('num_facture');
        });
    }
};
