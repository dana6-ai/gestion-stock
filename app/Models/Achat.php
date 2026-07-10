<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achat extends Model
{
    protected $fillable = [
        'produit_id', 'quantite', 'prix_unitaire', 'total',
        'fournisseur', 'num_facture', 'date_achat', 'notes'
    ];

    protected $casts = [
        'date_achat' => 'date',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }
}
