@extends('auth.layouts.admin')
@section('title', 'Détails produit')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📄 Détails produit</h2>
    <a href="{{ route('produits.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Code :</strong> {{ $produit->code_produit }}</p>
                <p><strong>Nom :</strong> {{ $produit->nom }}</p>
                <p><strong>Catégorie :</strong> {{ $produit->categorie ?? '-' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Stock :</strong> {{ $produit->quantite_stock }}</p>
                <p><strong>Seuil :</strong> {{ $produit->seuil_alerte }}</p>
                <p><strong>Prix vente :</strong> {{ number_format($produit->prix_vente, 0, ',', ' ') }} FC</p>
            </div>
        </div>
    </div>
</div>
@endsection
