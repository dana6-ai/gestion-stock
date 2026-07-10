<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    protected $table = 'mouvements_stock';
    
    protected $fillable = [
        'produit_id', 'type_mouvement', 'origine', 'quantite',
        'quantite_avant', 'quantite_apres', 'prix_unitaire',
        'reference_id', 'reference_type', 'notes'
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }
}
