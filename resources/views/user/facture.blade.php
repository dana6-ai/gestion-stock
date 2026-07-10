@extends('layouts.user')

@section('title', 'Facture #' . $vente->num_facture)

@section('content')
<div class="fade-in-up">
    <div class="card" style="border: 1px solid #E8E8E8; border-radius: 12px;">
        <div class="card-header" style="background: #F8F6FF; border-bottom: 2px solid #E8E8E8; padding: 20px 24px;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold" style="color: #1A1A2E;">
                        <i class="bi bi-receipt" style="color: #6C3CE1;"></i> Facture
                    </h4>
                    <p class="text-muted small mb-0">N° {{ $vente->num_facture }}</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-{{ $vente->statut == 'livre' ? 'success' : ($vente->statut == 'en_attente' ? 'warning' : 'secondary') }}" style="padding: 8px 20px; font-size: 0.9rem;">
                        {{ strtoupper($vente->statut) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body" style="padding: 24px;">
            <!-- Informations client -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold" style="color: #1A1A2E;">Client</h6>
                    <p class="mb-0">{{ $vente->client }}</p>
                    <p class="mb-0 text-muted small">{{ $vente->telephone }}</p>
                    <p class="text-muted small">{{ $vente->adresse_livraison }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h6 class="fw-bold" style="color: #1A1A2E;">Détails</h6>
                    <p class="mb-0 text-muted small">Date: {{ $vente->date_vente->format('d/m/Y H:i') }}</p>
                    <p class="text-muted small">Facture: {{ $vente->num_facture }}</p>
                </div>
            </div>

            <!-- Tableau des produits -->
            <div class="table-responsive">
                <table class="table table-bordered" style="border-color: #E8E8E8;">
                    <thead style="background: #F8F6FF;">
                        <tr>
                            <th style="border-color: #E8E8E8;">#</th>
                            <th style="border-color: #E8E8E8;">Produit</th>
                            <th style="border-color: #E8E8E8;" class="text-center">Quantité</th>
                            <th style="border-color: #E8E8E8;" class="text-end">Prix unitaire</th>
                            <th style="border-color: #E8E8E8;" class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($facture as $index => $item)
                        <tr>
                            <td style="border-color: #E8E8E8;">{{ $index + 1 }}</td>
                            <td style="border-color: #E8E8E8;">{{ $item->produit->nom ?? 'N/A' }}</td>
                            <td style="border-color: #E8E8E8;" class="text-center">{{ $item->quantite }}</td>
                            <td style="border-color: #E8E8E8;" class="text-end">{{ number_format($item->prix_unitaire, 0, ',', ' ') }} FC</td>
                            <td style="border-color: #E8E8E8;" class="text-end fw-bold">{{ number_format($item->total, 0, ',', ' ') }} FC</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end" style="border-color: #E8E8E8;">Total</th>
                            <th class="text-end" style="border-color: #E8E8E8; color: #6C3CE1; font-size: 1.1rem;">
                                {{ number_format($total_facture, 0, ',', ' ') }} FC
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-3">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Imprimer
                </button>
                <a href="{{ route('utilisateur.commandes') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
