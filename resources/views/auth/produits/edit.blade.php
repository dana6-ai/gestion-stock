@extends('auth.layouts.admin')

@section('title', 'Modifier produit')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">✏️ Modifier produit</h1>
        <a href="{{ route('admin.produits.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <form action="{{ route('admin.produits.update', $produit) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" class="form-control" value="{{ $produit->code_produit }}" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="nom" class="form-control" value="{{ $produit->nom }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Prix achat *</label>
                        <input type="number" step="0.01" name="prix_achat" class="form-control" value="{{ $produit->prix_achat }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Prix vente *</label>
                        <input type="number" step="0.01" name="prix_vente" class="form-control" value="{{ $produit->prix_vente }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Seuil alerte *</label>
                        <input type="number" name="seuil_alerte" class="form-control" value="{{ $produit->seuil_alerte }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Catégorie</label>
                        <input type="text" name="categorie" class="form-control" value="{{ $produit->categorie }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fournisseur</label>
                        <input type="text" name="fournisseur" class="form-control" value="{{ $produit->fournisseur }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $produit->description }}</textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Mettre à jour</button>
                        <a href="{{ route('admin.produits.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
