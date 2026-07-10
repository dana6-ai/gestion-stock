<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResetSeeder extends Seeder
{
    public function run(): void
    {
        // Vider les tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('mouvements_stock')->truncate();
        DB::table('ventes')->truncate();
        DB::table('achats')->truncate();
        DB::table('produits')->truncate();
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Re-exécuter les seeders
        $this->call([
            UserSeeder::class,
            ProduitSeeder::class,
            AchatSeeder::class,
            VenteSeeder::class,
        ]);

        $this->command->info('✅ Base de données réinitialisée avec succès !');
    }
}
