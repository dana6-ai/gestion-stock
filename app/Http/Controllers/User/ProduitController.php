<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\MouvementStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::orderBy('nom');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('categorie', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        $produits = $query->get();
        $categories = Produit::distinct()->pluck('categorie');

        return view('user.produits.index', compact('produits', 'categories'));
    }

    public function show(Produit $produit)
    {
        return view('user.produits.show', compact('produit'));
    }

    public function ajouterPanier(Request $request)
    {
        // Vérifier si l'utilisateur est admin
        if (auth()->user()->role === 'admin') {
            return response()->json([
                'success' => false,
                'error' => 'Les administrateurs ne peuvent pas effectuer d\'achats'
            ], 403);
        }

        try {
            $produit = Produit::find($request->produit_id);
            
            if (!$produit) {
                return response()->json([
                    'success' => false,
                    'error' => 'Produit non trouvé'
                ], 404);
            }

            if ($produit->quantite_stock <= 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Ce produit est en rupture de stock'
                ], 400);
            }

            if ($produit->quantite_stock < $request->quantite) {
                return response()->json([
                    'success' => false,
                    'error' => 'Stock insuffisant. Disponible: ' . $produit->quantite_stock
                ], 400);
            }

            $panier = session()->get('cart', []);
            
            if (isset($panier[$produit->id])) {
                $nouvelle_quantite = $panier[$produit->id]['quantite'] + $request->quantite;
                if ($nouvelle_quantite > $produit->quantite_stock) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Quantité totale dépasse le stock disponible'
                    ], 400);
                }
                $panier[$produit->id]['quantite'] = $nouvelle_quantite;
            } else {
                $panier[$produit->id] = [
                    'id' => $produit->id,
                    'nom' => $produit->nom,
                    'prix' => $produit->prix_vente,
                    'quantite' => $request->quantite,
                    'stock' => $produit->quantite_stock,
                ];
            }

            session()->put('cart', $panier);

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté au panier',
                'cart_count' => count($panier),
                'cart_total' => $this->getCartTotal()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Une erreur est survenue'
            ], 500);
        }
    }

    private function getCartTotal()
    {
        $panier = session()->get('cart', []);
        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }
        return $total;
    }

    public function panier()
    {
        // Vérifier si l'utilisateur est admin
        if (auth()->user()->role === 'admin') {
            return redirect()->route('utilisateur.produits.index')
                ->with('error', 'Les administrateurs ne peuvent pas accéder au panier');
        }

        $panier = session()->get('cart', []);
        $total = $this->getCartTotal();
        return view('user.panier', compact('panier', 'total'));
    }

    public function supprimerPanier(Request $request)
    {
        // Vérifier si l'utilisateur est admin
        if (auth()->user()->role === 'admin') {
            return response()->json([
                'success' => false,
                'error' => 'Les administrateurs ne peuvent pas effectuer d\'achats'
            ], 403);
        }

        $panier = session()->get('cart', []);
        
        if (isset($panier[$request->produit_id])) {
            unset($panier[$request->produit_id]);
            session()->put('cart', $panier);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produit retiré du panier',
            'cart_count' => count($panier),
            'cart_total' => $this->getCartTotal()
        ]);
    }

    public function passerCommande(Request $request)
    {
        // Vérifier si l'utilisateur est admin
        if (auth()->user()->role === 'admin') {
            return redirect()->route('utilisateur.produits.index')
                ->with('error', 'Les administrateurs ne peuvent pas passer de commande');
        }

        $panier = session()->get('cart', []);
        
        if (empty($panier)) {
            return redirect()->route('utilisateur.produits.index')
                ->with('error', 'Votre panier est vide');
        }

        $request->validate([
            'adresse_livraison' => 'required|string|max:255',
            'telephone' => 'required|string|max:50',
        ]);

        try {
            DB::beginTransaction();
            
            $num_facture = 'VENT-' . date('YmdHis') . '-' . rand(1000, 9999);
            
            // Vérifier l'unicité
            while (Vente::where('num_facture', $num_facture)->exists()) {
                $num_facture = 'VENT-' . date('YmdHis') . '-' . rand(1000, 9999);
            }
            
            foreach ($panier as $item) {
                $produit = Produit::find($item['id']);
                
                if (!$produit) {
                    throw new \Exception("Produit non trouvé");
                }
                
                if ($produit->quantite_stock < $item['quantite']) {
                    throw new \Exception("Stock insuffisant pour {$produit->nom}");
                }

                $total = $item['prix'] * $item['quantite'];

                Vente::create([
                    'produit_id' => $produit->id,
                    'user_id' => auth()->id(),
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix'],
                    'total' => $total,
                    'client' => auth()->user()->name,
                    'num_facture' => $num_facture,
                    'date_vente' => now(),
                    'statut' => 'en_attente',
                    'adresse_livraison' => $request->adresse_livraison,
                    'telephone' => $request->telephone,
                    'notes' => "Commande en ligne",
                ]);

                $quantite_avant = $produit->quantite_stock;
                $produit->quantite_stock -= $item['quantite'];
                $produit->save();

                MouvementStock::create([
                    'produit_id' => $produit->id,
                    'type_mouvement' => 'sortie',
                    'origine' => 'vente',
                    'quantite' => $item['quantite'],
                    'quantite_avant' => $quantite_avant,
                    'quantite_apres' => $produit->quantite_stock,
                    'prix_unitaire' => $item['prix'],
                    'notes' => "Commande n°{$num_facture}",
                ]);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('utilisateur.commandes')
                ->with('success', '✅ Commande passée avec succès ! Facture n°' . $num_facture);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('utilisateur.panier')
                ->with('error', '❌ ' . $e->getMessage());
        }
    }

    public function commandes()
    {
        $ventes = Vente::with('produit')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.commandes', compact('ventes'));
    }

    public function facture(Vente $vente)
    {
        if ($vente->user_id != auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }
        
        $facture = Vente::where('num_facture', $vente->num_facture)
            ->with('produit')
            ->get();
        
        $total_facture = $facture->sum('total');
        
        return view('user.facture', compact('facture', 'vente', 'total_facture'));
    }
}
