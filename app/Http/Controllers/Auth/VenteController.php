<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use Illuminate\Http\Request;

class VenteController extends Controller
{
    public function index()
    {
        $ventes = Vente::with('produit', 'user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('auth.ventes.index', compact('ventes'));
    }

    public function show(Vente $vente)
    {
        return view('auth.ventes.show', compact('vente'));
    }

    public function updateStatut(Request $request, Vente $vente)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,confirme,expedie,livre,annule',
        ]);

        $vente->update(['statut' => $request->statut]);

        // Si la commande est annulée, remettre le stock
        if ($request->statut === 'annule') {
            $produit = $vente->produit;
            $produit->quantite_stock += $vente->quantite;
            $produit->save();

            // Créer un mouvement de stock pour l'annulation
            \App\Models\MouvementStock::create([
                'produit_id' => $produit->id,
                'type_mouvement' => 'entree',
                'origine' => 'ajustement',
                'quantite' => $vente->quantite,
                'quantite_avant' => $produit->quantite_stock - $vente->quantite,
                'quantite_apres' => $produit->quantite_stock,
                'prix_unitaire' => $vente->prix_unitaire,
                'notes' => "Annulation de la commande n°{$vente->num_facture}",
            ]);
        }

        return redirect()->route('admin.ventes.index')
            ->with('success', 'Statut de la commande mis à jour avec succès');
    }
}
