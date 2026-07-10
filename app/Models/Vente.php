<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vente extends Model
{
    protected $fillable = [
        'produit_id', 'user_id', 'quantite', 'prix_unitaire', 'total',
        'client', 'num_facture', 'date_vente', 'statut', 
        'adresse_livraison', 'telephone', 'notes'
    ];

    protected $casts = [
        'date_vente' => 'date',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
