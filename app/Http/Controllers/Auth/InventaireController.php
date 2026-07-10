<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;

class InventaireController extends Controller
{
    public function index()
    {
        $produits = Produit::orderBy('nom')->get();
        return view('auth.inventaire.index', compact('produits'));
    }

    public function ajuster(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'nouvelle_quantite' => 'required|integer|min:0',
        ]);

        $produit = Produit::find($request->produit_id);
        $produit->quantite_stock = $request->nouvelle_quantite;
        $produit->save();

        return redirect()->route('admin.inventaire.index')->with('success', 'Inventaire mis à jour avec succès');
    }
}
