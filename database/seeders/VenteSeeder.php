<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vente;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class VenteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ventes')->delete();
        
        $produits = Produit::where('quantite_stock', '>', 0)->get();
        $users = User::all();
        
        foreach ($produits as $produit) {
            $qte = rand(1, min(3, $produit->quantite_stock));
            $user = $users->random();
            
            Vente::create([
                'produit_id' => $produit->id,
                'user_id' => $user->id,
                'quantite' => $qte,
                'prix_unitaire' => $produit->prix_vente,
                'total' => $produit->prix_vente * $qte,
                'client' => $user->name,
                'num_facture' => 'VENT-' . strtoupper(uniqid()),
                'date_vente' => now()->subDays(rand(1, 15)),
                'statut' => 'livre',
                'notes' => 'Vente client',
                'adresse_livraison' => $user->adresse,
                'telephone' => $user->telephone,
            ]);
        }
        
        $this->command->info('✅ Ventes créées !');
    }
}
