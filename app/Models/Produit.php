<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    protected $fillable = [
        'code_produit', 'nom', 'description', 'quantite_stock',
        'seuil_alerte', 'prix_achat', 'prix_vente', 'categorie', 'fournisseur'
    ];

    protected $casts = [
        'quantite_stock' => 'integer',
        'seuil_alerte' => 'integer',
        'prix_achat' => 'decimal:2',
        'prix_vente' => 'decimal:2',
    ];

    public function achats(): HasMany
    {
        return $this->hasMany(Achat::class);
    }

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function estEnRupture(): bool
    {
        return $this->quantite_stock <= 0;
    }

    public function estAlerte(): bool
    {
        return $this->quantite_stock <= $this->seuil_alerte && $this->quantite_stock > 0;
    }

    public function getStatutAttribute(): string
    {
        if ($this->estEnRupture()) return 'rupture';
        if ($this->estAlerte()) return 'alerte';
        return 'normal';
    }
}
