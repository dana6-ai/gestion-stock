<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Achat;
use App\Models\Produit;
use Illuminate\Http\Request;

class AchatController extends Controller
{
    public function index()
    {
        $achats = Achat::with('produit')->orderBy('created_at', 'desc')->get();
        return view('auth.achats.index', compact('achats'));
    }

    public function create()
    {
        $produits = Produit::orderBy('nom')->get();
        return view('auth.achats.create', compact('produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric',
            'date_achat' => 'required|date',
        ]);

        $produit = Produit::find($request->produit_id);
        $total = $request->quantite * $request->prix_unitaire;

        Achat::create([
            'produit_id' => $request->produit_id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire,
            'total' => $total,
            'fournisseur' => $request->fournisseur,
            'num_facture' => $request->num_facture,
            'date_achat' => $request->date_achat,
            'notes' => $request->notes,
        ]);

        // Mettre à jour le stock
        $produit->quantite_stock += $request->quantite;
        $produit->save();

        return redirect()->route('admin.achats.index')->with('success', 'Achat enregistré avec succès');
    }

    public function show(Achat $achat)
    {
        return view('auth.achats.show', compact('achat'));
    }
}
