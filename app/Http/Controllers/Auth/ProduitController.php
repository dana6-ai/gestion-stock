<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::orderBy('nom')->get();
        return view('auth.produits.index', compact('produits'));
    }

    public function create()
    {
        return view('auth.produits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code_produit' => 'required|unique:produits',
            'nom' => 'required',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
            'seuil_alerte' => 'required|integer',
        ]);

        Produit::create($request->all());
        return redirect()->route('admin.produits.index')->with('success', 'Produit créé avec succès');
    }

    public function edit(Produit $produit)
    {
        return view('auth.produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit)
    {
        $request->validate([
            'nom' => 'required',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
            'seuil_alerte' => 'required|integer',
        ]);

        $produit->update($request->all());
        return redirect()->route('admin.produits.index')->with('success', 'Produit modifié avec succès');
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('admin.produits.index')->with('success', 'Produit supprimé');
    }

    public function show(Produit $produit)
    {
        return view('auth.produits.show', compact('produit'));
    }
}
