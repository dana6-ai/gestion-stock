<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MouvementStock;
use App\Models\Produit;
use Illuminate\Support\Facades\DB;

class MouvementSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les anciens mouvements
        MouvementStock::query()->delete();
        DB::statement('ALTER TABLE mouvements_stock AUTO_INCREMENT = 1;');
        
        $produits = Produit::all();
        
        foreach ($produits as $produit) {
            // Mouvement d'entrée
            MouvementStock::create([
                'produit_id' => $produit->id,
                'type_mouvement' => 'entree',
                'origine' => 'achat',
                'quantite' => $produit->quantite_stock,
                'quantite_avant' => 0,
                'quantite_apres' => $produit->quantite_stock,
                'prix_unitaire' => $produit->prix_achat,
                'notes' => 'Achat initial',
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
            
            // Mouvement de sortie si stock > 0
            if ($produit->quantite_stock > 0) {
                $qte = rand(1, min(3, $produit->quantite_stock));
                MouvementStock::create([
                    'produit_id' => $produit->id,
                    'type_mouvement' => 'sortie',
                    'origine' => 'vente',
                    'quantite' => $qte,
                    'quantite_avant' => $produit->quantite_stock,
                    'quantite_apres' => $produit->quantite_stock - $qte,
                    'prix_unitaire' => $produit->prix_vente,
                    'notes' => 'Vente client',
                    'created_at' => now()->subDays(rand(1, 15)),
                ]);
            }
        }
        
        $this->command->info('✅ Mouvements de stock créés !');
    }
}
