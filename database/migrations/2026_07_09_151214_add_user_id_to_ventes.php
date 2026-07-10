<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            if (!Schema::hasColumn('ventes', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('ventes', 'statut')) {
                $table->enum('statut', ['en_attente', 'confirme', 'expedie', 'livre', 'annule'])->default('en_attente')->after('num_facture');
            }
            if (!Schema::hasColumn('ventes', 'adresse_livraison')) {
                $table->text('adresse_livraison')->nullable()->after('statut');
            }
            if (!Schema::hasColumn('ventes', 'telephone')) {
                $table->string('telephone')->nullable()->after('adresse_livraison');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'statut', 'adresse_livraison', 'telephone']);
        });
    }
};
