@extends('auth.layouts.admin')

@section('title', 'Dashboard Achats')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">📊 Dashboard Achats</h1>
            <p class="text-muted">Statistiques et gestion des approvisionnements</p>
        </div>
        <a href="{{ route('admin.achats.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouvel achat
        </a>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-primary-gradient">
                <div class="stat-icon"><i class="bi bi-cart-plus"></i></div>
                <div class="stat-label">Total Achats</div>
                <div class="stat-number">{{ \App\Models\Achat::count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-success-gradient">
                <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-label">Montant Total</div>
                <div class="stat-number">{{ number_format(\App\Models\Achat::sum('total'), 0, ',', ' ') }} FC</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-info-gradient">
                <div class="stat-icon"><i class="bi bi-box"></i></div>
                <div class="stat-label">Total Produits</div>
                <div class="stat-number">{{ \App\Models\Achat::sum('quantite') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-warning-gradient">
                <div class="stat-icon"><i class="bi bi-truck"></i></div>
                <div class="stat-label">Fournisseurs</div>
                <div class="stat-number">{{ \App\Models\Achat::distinct('fournisseur')->count('fournisseur') }}</div>
            </div>
        </div>
    </div>

    <!-- Liste des achats -->
    <div class="card card-custom">
        <div class="card-header card-header-gradient-primary">
            <i class="bi bi-list"></i> Historique des achats
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th>Fournisseur</th>
                            <th>Qté</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($achats as $achat)
                        <tr>
                            <td>{{ $achat->id }}</td>
                            <td>{{ $achat->produit->nom ?? 'N/A' }}</td>
                            <td>{{ $achat->fournisseur ?? '-' }}</td>
                            <td>{{ $achat->quantite }}</td>
                            <td>{{ number_format($achat->total, 0, ',', ' ') }} FC</td>
                            <td>{{ $achat->date_achat->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.achats.show', $achat) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Aucun achat</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
