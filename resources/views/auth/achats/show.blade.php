@extends('auth.layouts.admin')
@section('title', 'Détails achat')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📄 Achat #{{ $achat->id }}</h2>
    <a href="{{ route('achats.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Produit :</strong> {{ $achat->produit->nom ?? 'N/A' }}</p>
                <p><strong>Quantité :</strong> {{ $achat->quantite }}</p>
                <p><strong>Prix unitaire :</strong> {{ number_format($achat->prix_unitaire, 0, ',', ' ') }} FC</p>
            </div>
            <div class="col-md-6">
                <p><strong>Total :</strong> {{ number_format($achat->total, 0, ',', ' ') }} FC</p>
                <p><strong>Fournisseur :</strong> {{ $achat->fournisseur ?? '-' }}</p>
                <p><strong>Date :</strong> {{ $achat->date_achat->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

