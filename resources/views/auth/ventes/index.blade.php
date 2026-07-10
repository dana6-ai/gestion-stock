@extends('auth.layouts.admin')

@section('title', 'Gestion des ventes')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">💰 Gestion des ventes</h1>
            <p class="text-muted">Suivi et validation des commandes</p>
        </div>
        <div>
            <span class="badge bg-primary">{{ $ventes->count() }} commandes</span>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Facture</th>
                            <th>Client</th>
                            <th>Produit</th>
                            <th>Qté</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ventes as $vente)
                        <tr>
                            <td>{{ $vente->id }}</td>
                            <td>
                                <span class="badge badge-primary">{{ $vente->num_facture }}</span>
                            </td>
                            <td>{{ $vente->client }}</td>
                            <td>{{ $vente->produit->nom ?? 'N/A' }}</td>
                            <td>{{ $vente->quantite }}</td>
                            <td class="fw-bold">{{ number_format($vente->total, 0, ',', ' ') }} FC</td>
                            <td>
                                <span class="badge bg-{{ $vente->statut == 'livre' ? 'success' : ($vente->statut == 'en_attente' ? 'warning' : ($vente->statut == 'annule' ? 'danger' : 'info')) }}">
                                    {{ $vente->statut }}
                                </span>
                            </td>
                            <td>{{ $vente->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.ventes.show', $vente) }}" class="btn btn-sm btn-info" title="Voir les détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.ventes.statut', $vente) }}" method="POST" class="d-inline">
                                        @csrf
                                        <select name="statut" class="form-select form-select-sm" style="width: 130px; display: inline-block; border-radius: 0;" onchange="this.form.submit()">
                                            <option value="en_attente" {{ $vente->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                            <option value="confirme" {{ $vente->statut == 'confirme' ? 'selected' : '' }}>Confirmée</option>
                                            <option value="expedie" {{ $vente->statut == 'expedie' ? 'selected' : '' }}>Expédiée</option>
                                            <option value="livre" {{ $vente->statut == 'livre' ? 'selected' : '' }}>Livrée</option>
                                            <option value="annule" {{ $vente->statut == 'annule' ? 'selected' : '' }}>Annulée</option>
                                        </select>
                                    </form>
                                    <a href="{{ route('utilisateur.facture', $vente) }}" target="_blank" class="btn btn-sm btn-success" title="Voir la facture">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="bi bi-cart-check fs-1 d-block"></i>
                                Aucune vente enregistrée
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
        </div>
    </div>
</div>
@endsection
