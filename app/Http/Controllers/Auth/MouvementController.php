<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use Illuminate\Http\Request;

class MouvementController extends Controller
{
    public function index(Request $request)
    {
        $query = MouvementStock::with('produit')->orderBy('created_at', 'desc');

        if ($request->filled('produit_id')) {
            $query->where('produit_id', $request->produit_id);
        }

        if ($request->filled('type_mouvement')) {
            $query->where('type_mouvement', $request->type_mouvement);
        }

        $mouvements = $query->get();
        $produits = Produit::orderBy('nom')->get();

        return view('auth.mouvements.index', compact('mouvements', 'produits'));
    }
}
