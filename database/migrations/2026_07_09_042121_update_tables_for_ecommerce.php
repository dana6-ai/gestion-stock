<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ajouter image à produits
        if (!Schema::hasColumn('produits', 'image')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->string('image')->nullable()->after('description');
            });
        }

        // Ajouter colonnes à ventes
        if (!Schema::hasColumn('ventes', 'user_id')) {
            Schema::table('ventes', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('client')->constrained('users')->onDelete('set null');
                $table->enum('statut', ['en_attente', 'confirme', 'expedie', 'livre', 'annule'])->default('en_attente')->after('num_facture');
                $table->string('adresse_livraison')->nullable()->after('statut');
                $table->string('telephone')->nullable()->after('adresse_livraison');
            });
        }

        // Ajouter colonnes à users
        if (!Schema::hasColumn('users', 'telephone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('telephone')->nullable()->after('email');
                $table->text('adresse')->nullable()->after('telephone');
            });
        }
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'statut', 'adresse_livraison', 'telephone']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telephone', 'adresse']);
        });
    }
};
