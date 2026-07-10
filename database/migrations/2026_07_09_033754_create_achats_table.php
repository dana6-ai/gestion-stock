<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained('produits')->onDelete('cascade');
            $table->integer('quantite');
            $table->decimal('prix_unitaire', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('fournisseur')->nullable();
            $table->string('num_facture')->nullable()->unique();
            $table->date('date_achat');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('date_achat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achats');
    }
};
