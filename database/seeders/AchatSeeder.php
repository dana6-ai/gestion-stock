<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Achat;
use App\Models\Produit;
use Illuminate\Support\Facades\DB;

class AchatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('achats')->delete();
        
        $produits = Produit::all();
        
        foreach ($produits as $produit) {
            Achat::create([
                'produit_id' => $produit->id,
                'quantite' => rand(5, 20),
                'prix_unitaire' => $produit->prix_achat,
                'total' => $produit->prix_achat * rand(5, 20),
                'fournisseur' => $produit->fournisseur,
                'num_facture' => 'FACT-' . strtoupper(uniqid()),
                'date_achat' => now()->subDays(rand(1, 30)),
                'notes' => 'Achat initial',
            ]);
        }
        
        $this->command->info('✅ Achats créés !');
    }
}
