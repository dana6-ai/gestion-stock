<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produit;
use Illuminate\Support\Facades\DB;

class ProduitSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les anciens produits
        DB::table('produits')->delete();
        
        $produits = [
            // ============================================
            // CATÉGORIE : INFORMATIQUE (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-001',
                'nom' => 'Laptop Dell XPS 13',
                'description' => 'Ordinateur portable haut de gamme',
                'quantite_stock' => 15,
                'seuil_alerte' => 5,
                'prix_achat' => 450000,
                'prix_vente' => 650000,
                'categorie' => 'Informatique',
                'fournisseur' => 'Dell France',
            ],
            [
                'code_produit' => 'PRD-002',
                'nom' => 'Écran LG 27 pouces 4K',
                'description' => 'Moniteur professionnel 4K',
                'quantite_stock' => 8,
                'seuil_alerte' => 3,
                'prix_achat' => 180000,
                'prix_vente' => 280000,
                'categorie' => 'Informatique',
                'fournisseur' => 'LG Electronics',
            ],
            [
                'code_produit' => 'PRD-003',
                'nom' => 'Clavier Mécanique Corsair',
                'description' => 'Clavier gaming RGB mécanique',
                'quantite_stock' => 12,
                'seuil_alerte' => 4,
                'prix_achat' => 35000,
                'prix_vente' => 55000,
                'categorie' => 'Informatique',
                'fournisseur' => 'Corsair',
            ],
            [
                'code_produit' => 'PRD-004',
                'nom' => 'Souris Logitech MX Master',
                'description' => 'Souris sans fil professionnelle',
                'quantite_stock' => 18,
                'seuil_alerte' => 5,
                'prix_achat' => 25000,
                'prix_vente' => 45000,
                'categorie' => 'Informatique',
                'fournisseur' => 'Logitech',
            ],

            // ============================================
            // CATÉGORIE : TÉLÉPHONIE (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-005',
                'nom' => 'iPhone 15 Pro Max',
                'description' => 'Smartphone Apple 6.7 pouces',
                'quantite_stock' => 6,
                'seuil_alerte' => 2,
                'prix_achat' => 800000,
                'prix_vente' => 1100000,
                'categorie' => 'Téléphonie',
                'fournisseur' => 'Apple Store',
            ],
            [
                'code_produit' => 'PRD-006',
                'nom' => 'Samsung Galaxy S24',
                'description' => 'Smartphone Samsung 6.8 pouces',
                'quantite_stock' => 8,
                'seuil_alerte' => 3,
                'prix_achat' => 650000,
                'prix_vente' => 900000,
                'categorie' => 'Téléphonie',
                'fournisseur' => 'Samsung France',
            ],
            [
                'code_produit' => 'PRD-007',
                'nom' => 'Xiaomi Redmi Note 13',
                'description' => 'Smartphone Xiaomi économique',
                'quantite_stock' => 15,
                'seuil_alerte' => 5,
                'prix_achat' => 200000,
                'prix_vente' => 300000,
                'categorie' => 'Téléphonie',
                'fournisseur' => 'Xiaomi France',
            ],
            [
                'code_produit' => 'PRD-008',
                'nom' => 'Google Pixel 8',
                'description' => 'Smartphone Google pure Android',
                'quantite_stock' => 5,
                'seuil_alerte' => 2,
                'prix_achat' => 400000,
                'prix_vente' => 550000,
                'categorie' => 'Téléphonie',
                'fournisseur' => 'Google Store',
            ],

            // ============================================
            // CATÉGORIE : ÉLECTROMÉNAGER (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-009',
                'nom' => 'Cafetière Expresso Delonghi',
                'description' => 'Machine à café automatique',
                'quantite_stock' => 25,
                'seuil_alerte' => 10,
                'prix_achat' => 80000,
                'prix_vente' => 150000,
                'categorie' => 'Électroménager',
                'fournisseur' => 'Delonghi',
            ],
            [
                'code_produit' => 'PRD-010',
                'nom' => 'Réfrigérateur Samsung 550L',
                'description' => 'Réfrigérateur américain No Frost',
                'quantite_stock' => 5,
                'seuil_alerte' => 2,
                'prix_achat' => 350000,
                'prix_vente' => 550000,
                'categorie' => 'Électroménager',
                'fournisseur' => 'Samsung France',
            ],
            [
                'code_produit' => 'PRD-011',
                'nom' => 'Machine à Laver Whirlpool',
                'description' => 'Lave-linge frontal 9kg',
                'quantite_stock' => 7,
                'seuil_alerte' => 3,
                'prix_achat' => 250000,
                'prix_vente' => 400000,
                'categorie' => 'Électroménager',
                'fournisseur' => 'Whirlpool France',
            ],
            [
                'code_produit' => 'PRD-012',
                'nom' => 'Aspirateur Dyson V15',
                'description' => 'Aspirateur balai sans fil',
                'quantite_stock' => 8,
                'seuil_alerte' => 3,
                'prix_achat' => 220000,
                'prix_vente' => 350000,
                'categorie' => 'Électroménager',
                'fournisseur' => 'Dyson',
            ],

            // ============================================
            // CATÉGORIE : PÉRIPHÉRIQUES (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-013',
                'nom' => 'Casque Sony WH-1000XM5',
                'description' => 'Casque Bluetooth réduction de bruit',
                'quantite_stock' => 14,
                'seuil_alerte' => 5,
                'prix_achat' => 120000,
                'prix_vente' => 200000,
                'categorie' => 'Périphériques',
                'fournisseur' => 'Sony France',
            ],
            [
                'code_produit' => 'PRD-014',
                'nom' => 'Webcam Logitech C920',
                'description' => 'Webcam Full HD 1080p',
                'quantite_stock' => 18,
                'seuil_alerte' => 5,
                'prix_achat' => 25000,
                'prix_vente' => 45000,
                'categorie' => 'Périphériques',
                'fournisseur' => 'Logitech',
            ],
            [
                'code_produit' => 'PRD-015',
                'nom' => 'SSD Samsung 1TB Externe',
                'description' => 'SSD Externe USB-C 1000MB/s',
                'quantite_stock' => 10,
                'seuil_alerte' => 4,
                'prix_achat' => 45000,
                'prix_vente' => 75000,
                'categorie' => 'Périphériques',
                'fournisseur' => 'Samsung France',
            ],
            [
                'code_produit' => 'PRD-016',
                'nom' => 'Hub USB-C 7 en 1 Anker',
                'description' => 'Hub USB-C avec HDMI, USB 3.0',
                'quantite_stock' => 20,
                'seuil_alerte' => 8,
                'prix_achat' => 15000,
                'prix_vente' => 25000,
                'categorie' => 'Périphériques',
                'fournisseur' => 'Anker',
            ],

            // ============================================
            // CATÉGORIE : AUDIO (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-017',
                'nom' => 'Enceinte JBL Charge 5',
                'description' => 'Enceinte Bluetooth étanche IPX7',
                'quantite_stock' => 18,
                'seuil_alerte' => 5,
                'prix_achat' => 45000,
                'prix_vente' => 75000,
                'categorie' => 'Audio',
                'fournisseur' => 'JBL',
            ],
            [
                'code_produit' => 'PRD-018',
                'nom' => 'Barre de Son Sonos Beam',
                'description' => 'Barre de son Dolby Atmos',
                'quantite_stock' => 5,
                'seuil_alerte' => 2,
                'prix_achat' => 200000,
                'prix_vente' => 320000,
                'categorie' => 'Audio',
                'fournisseur' => 'Sonos',
            ],
            [
                'code_produit' => 'PRD-019',
                'nom' => 'Écouteurs Bose QuietComfort',
                'description' => 'Écouteurs intra-auriculaires',
                'quantite_stock' => 12,
                'seuil_alerte' => 4,
                'prix_achat' => 85000,
                'prix_vente' => 140000,
                'categorie' => 'Audio',
                'fournisseur' => 'Bose',
            ],
            [
                'code_produit' => 'PRD-020',
                'nom' => 'Micro-Casque Shure MV7',
                'description' => 'Micro-casque professionnel USB',
                'quantite_stock' => 8,
                'seuil_alerte' => 3,
                'prix_achat' => 100000,
                'prix_vente' => 160000,
                'categorie' => 'Audio',
                'fournisseur' => 'Shure',
            ],

            // ============================================
            // CATÉGORIE : MAISON CONNECTÉE (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-021',
                'nom' => 'Ampoule Philips Hue',
                'description' => 'Ampoule LED intelligente 16M couleurs',
                'quantite_stock' => 22,
                'seuil_alerte' => 10,
                'prix_achat' => 8000,
                'prix_vente' => 15000,
                'categorie' => 'Maison Connectée',
                'fournisseur' => 'Philips',
            ],
            [
                'code_produit' => 'PRD-022',
                'nom' => 'Caméra Arlo Pro 4',
                'description' => 'Caméra extérieure 2K',
                'quantite_stock' => 7,
                'seuil_alerte' => 2,
                'prix_achat' => 100000,
                'prix_vente' => 180000,
                'categorie' => 'Maison Connectée',
                'fournisseur' => 'Arlo',
            ],
            [
                'code_produit' => 'PRD-023',
                'nom' => 'Thermostat Netatmo',
                'description' => 'Thermostat intelligent connecté',
                'quantite_stock' => 5,
                'seuil_alerte' => 2,
                'prix_achat' => 65000,
                'prix_vente' => 120000,
                'categorie' => 'Maison Connectée',
                'fournisseur' => 'Netatmo',
            ],
            [
                'code_produit' => 'PRD-024',
                'nom' => 'Prise Connectée TP-Link',
                'description' => 'Prise intelligente compatible Alexa',
                'quantite_stock' => 30,
                'seuil_alerte' => 10,
                'prix_achat' => 5000,
                'prix_vente' => 10000,
                'categorie' => 'Maison Connectée',
                'fournisseur' => 'TP-Link',
            ],

            // ============================================
            // CATÉGORIE : GAMING (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-025',
                'nom' => 'Manette Xbox Series X',
                'description' => 'Manette de jeu sans fil',
                'quantite_stock' => 12,
                'seuil_alerte' => 4,
                'prix_achat' => 20000,
                'prix_vente' => 35000,
                'categorie' => 'Gaming',
                'fournisseur' => 'Microsoft',
            ],
            [
                'code_produit' => 'PRD-026',
                'nom' => 'Casque Gaming SteelSeries',
                'description' => 'Casque gaming 7.1 surround',
                'quantite_stock' => 10,
                'seuil_alerte' => 4,
                'prix_achat' => 45000,
                'prix_vente' => 75000,
                'categorie' => 'Gaming',
                'fournisseur' => 'SteelSeries',
            ],
            [
                'code_produit' => 'PRD-027',
                'nom' => 'Souris Gaming Razer Viper',
                'description' => 'Souris gaming ultra-légère',
                'quantite_stock' => 15,
                'seuil_alerte' => 5,
                'prix_achat' => 30000,
                'prix_vente' => 50000,
                'categorie' => 'Gaming',
                'fournisseur' => 'Razer',
            ],
            [
                'code_produit' => 'PRD-028',
                'nom' => 'Tapis de Souris RGB',
                'description' => 'Tapis de souris gaming rétroéclairé',
                'quantite_stock' => 20,
                'seuil_alerte' => 8,
                'prix_achat' => 8000,
                'prix_vente' => 15000,
                'categorie' => 'Gaming',
                'fournisseur' => 'Razer',
            ],

            // ============================================
            // CATÉGORIE : BUREAUTIQUE (4 produits)
            // ============================================
            [
                'code_produit' => 'PRD-029',
                'nom' => 'Imprimante HP LaserJet',
                'description' => 'Imprimante laser noir et blanc',
                'quantite_stock' => 6,
                'seuil_alerte' => 2,
                'prix_achat' => 65000,
                'prix_vente' => 120000,
                'categorie' => 'Bureautique',
                'fournisseur' => 'HP France',
            ],
            [
                'code_produit' => 'PRD-030',
                'nom' => 'Scanner Epson Perfection',
                'description' => 'Scanner photo haute résolution',
                'quantite_stock' => 8,
                'seuil_alerte' => 3,
                'prix_achat' => 45000,
                'prix_vente' => 75000,
                'categorie' => 'Bureautique',
                'fournisseur' => 'Epson',
            ],
            [
                'code_produit' => 'PRD-031',
                'nom' => 'Relieur de Documents Fellowes',
                'description' => 'Relieur professionnel A4',
                'quantite_stock' => 10,
                'seuil_alerte' => 4,
                'prix_achat' => 35000,
                'prix_vente' => 55000,
                'categorie' => 'Bureautique',
                'fournisseur' => 'Fellowes',
            ],
            [
                'code_produit' => 'PRD-032',
                'nom' => 'Déchiqueteuse Fellowes',
                'description' => 'Déchiqueteuse de documents',
                'quantite_stock' => 12,
                'seuil_alerte' => 5,
                'prix_achat' => 40000,
                'prix_vente' => 65000,
                'categorie' => 'Bureautique',
                'fournisseur' => 'Fellowes',
            ],
        ];

        // Insérer tous les produits
        foreach ($produits as $produit) {
            Produit::create($produit);
        }

        $this->command->info('✅ ' . count($produits) . ' produits ajoutés !');
        $this->command->info('📊 4 produits par catégorie :');
        
        $categories = Produit::select('categorie', \DB::raw('count(*) as total'))
            ->groupBy('categorie')
            ->get();
        
        foreach ($categories as $cat) {
            $this->command->info('   - ' . ($cat->categorie ?? 'Sans catégorie') . ' : ' . $cat->total . ' produits');
        }
        
        $this->command->info('💰 Tous les prix sont en Francs Congolais (FC)');
    }
}
