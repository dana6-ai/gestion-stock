<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('code_produit')->unique();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->integer('quantite_stock')->default(0);
            $table->integer('seuil_alerte')->default(10);
            $table->decimal('prix_achat', 10, 2)->default(0);
            $table->decimal('prix_vente', 10, 2)->default(0);
            $table->string('categorie')->nullable();
            $table->string('fournisseur')->nullable();
            $table->timestamps();
            
            $table->index(['nom', 'categorie']);
            $table->index('quantite_stock');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
