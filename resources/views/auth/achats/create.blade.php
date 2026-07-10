@extends('auth.layouts.admin')

@section('title', 'Nouvel achat')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">➕ Nouvel achat</h1>
        <a href="{{ route('admin.achats.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <form action="{{ route('admin.achats.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Produit *</label>
                        <select name="produit_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($produits as $p)
                                <option value="{{ $p->id }}">{{ $p->code_produit }} - {{ $p->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Quantité *</label>
                        <input type="number" name="quantite" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Prix unitaire *</label>
                        <input type="number" step="0.01" name="prix_unitaire" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fournisseur</label>
                        <input type="text" name="fournisseur" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">N° facture</label>
                        <input type="text" name="num_facture" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date *</label>
                        <input type="date" name="date_achat" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Enregistrer</button>
                        <a href="{{ route('admin.achats.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
