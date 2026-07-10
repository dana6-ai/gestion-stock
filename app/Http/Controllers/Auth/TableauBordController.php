<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\MouvementStock;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableauBordController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_produits' => Produit::count(),
            'produits_rupture' => Produit::where('quantite_stock', '<=', 0)->count(),
            'produits_alerte' => Produit::where('quantite_stock', '>', 0)
                ->whereColumn('quantite_stock', '<=', 'seuil_alerte')->count(),
            'total_ventes' => Vente::count(),
            'total_clients' => User::where('id', '!=', 1)->count(),
            'chiffre_affaires' => Vente::sum('total'),
        ];

        // Commandes en cours
        $commandes_en_cours = Vente::with('produit', 'user')
            ->whereIn('statut', ['en_attente', 'confirme', 'expedie'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Dernières ventes
        $dernieres_ventes = Vente::with('produit', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Derniers mouvements
        $derniers_mouvements = MouvementStock::with('produit')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Produits en alerte
        $produits_alerte = Produit::where('quantite_stock', '>', 0)
            ->whereColumn('quantite_stock', '<=', 'seuil_alerte')
            ->limit(5)
            ->get();

        // Ventes par jour (7 derniers jours)
        $ventes_par_jour = Vente::select(DB::raw('DATE(date_vente) as date'), DB::raw('COUNT(*) as total'))
            ->where('date_vente', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return view('auth.tableau-bord', compact(
            'stats', 
            'commandes_en_cours', 
            'dernieres_ventes', 
            'derniers_mouvements', 
            'produits_alerte',
            'ventes_par_jour'
        ));
    }
}
