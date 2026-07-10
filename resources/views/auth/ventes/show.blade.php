@extends('auth.layouts.admin')

@section('title', 'Détails de la commande')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">📄 Détails de la commande</h1>
            <p class="text-muted">Facture n° <strong>{{ $vente->num_facture }}</strong></p>
        </div>
        <div>
            <a href="{{ route('admin.ventes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer"></i> Imprimer
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Informations de la commande -->
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header card-header-gradient-primary">
                    <i class="bi bi-info-circle"></i> Informations générales
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Facture :</div>
                        <div class="col-8">{{ $vente->num_facture }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Date :</div>
                        <div class="col-8">{{ $vente->date_vente->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Statut :</div>
                        <div class="col-8">
                            <span class="badge bg-{{ $vente->statut == 'livre' ? 'success' : ($vente->statut == 'en_attente' ? 'warning' : ($vente->statut == 'annule' ? 'danger' : 'info')) }}">
                                {{ strtoupper($vente->statut) }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Total :</div>
                        <div class="col-8 fw-bold" style="color: #6C3CE1;">
                            {{ number_format($vente->total, 0, ',', ' ') }} FC
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations client -->
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header card-header-gradient-success">
                    <i class="bi bi-person"></i> Client
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Nom :</div>
                        <div class="col-8">{{ $vente->client }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Téléphone :</div>
                        <div class="col-8">{{ $vente->telephone ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Adresse :</div>
                        <div class="col-8">{{ $vente->adresse_livraison ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Email :</div>
                        <div class="col-8">{{ $vente->user->email ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Détails des produits -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header card-header-gradient-warning">
                    <i class="bi bi-box"></i> Produits commandés
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produit</th>
                                    <th>Code</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-end">Prix unitaire</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $details = \App\Models\Vente::where('num_facture', $vente->num_facture)->get();
                                    $total = 0;
                                @endphp
                                @foreach($details as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->produit->nom ?? 'N/A' }}</strong></td>
                                    <td>{{ $item->produit->code_produit ?? '-' }}</td>
                                    <td class="text-center">{{ $item->quantite }}</td>
                                    <td class="text-end">{{ number_format($item->prix_unitaire, 0, ',', ' ') }} FC</td>
                                    <td class="text-end fw-bold">{{ number_format($item->total, 0, ',', ' ') }} FC</td>
                                </tr>
                                @php $total += $item->total; @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5" class="text-end">Total</th>
                                    <th class="text-end" style="color: #6C3CE1; font-size: 1.1rem;">
                                        {{ number_format($total, 0, ',', ' ') }} FC
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header card-header-gradient-primary">
                    <i class="bi bi-gear"></i> Actions
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.ventes.statut', $vente) }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Changer le statut</label>
                            <select name="statut" class="form-select">
                                <option value="en_attente" {{ $vente->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirme" {{ $vente->statut == 'confirme' ? 'selected' : '' }}>Confirmée</option>
                                <option value="expedie" {{ $vente->statut == 'expedie' ? 'selected' : '' }}>Expédiée</option>
                                <option value="livre" {{ $vente->statut == 'livre' ? 'selected' : '' }}>Livrée</option>
                                <option value="annule" {{ $vente->statut == 'annule' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check"></i> Mettre à jour
                            </button>
                        </div>
                        <div class="col-md-6 d-flex align-items-end justify-content-end">
                            <a href="{{ route('utilisateur.facture', $vente) }}" target="_blank" class="btn btn-success">
                                <i class="bi bi-receipt"></i> Voir la facture
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
