@extends('auth.layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">📊 Tableau de bord</h1>
            <p class="text-muted">Bienvenue {{ Auth::user()->name }} !</p>
        </div>
        <div>
            <span class="badge bg-primary"><i class="bi bi-clock"></i> {{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <a href="{{ route('admin.produits.index') }}" class="text-decoration-none">
                <div class="stat-card bg-primary-gradient">
                    <div class="stat-icon"><i class="bi bi-box"></i></div>
                    <div class="stat-label">Total Produits</div>
                    <div class="stat-number">{{ \App\Models\Produit::count() }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.inventaire.index') }}" class="text-decoration-none">
                <div class="stat-card bg-success-gradient">
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-label">En Stock</div>
                    <div class="stat-number">{{ \App\Models\Produit::where('quantite_stock', '>', 0)->count() }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.inventaire.index') }}" class="text-decoration-none">
                <div class="stat-card bg-warning-gradient">
                    <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="stat-label">Alerte Stock</div>
                    <div class="stat-number">{{ \App\Models\Produit::where('quantite_stock', '>', 0)->whereColumn('quantite_stock', '<=', 'seuil_alerte')->count() }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.inventaire.index') }}" class="text-decoration-none">
                <div class="stat-card bg-danger-gradient">
                    <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                    <div class="stat-label">Rupture</div>
                    <div class="stat-number">{{ \App\Models\Produit::where('quantite_stock', '<=', 0)->count() }}</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Deuxième ligne -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                <div class="stat-card bg-info-gradient">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <div class="stat-label">Total Clients</div>
                    <div class="stat-number">{{ \App\Models\User::where('id', '!=', 1)->count() }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.ventes.index') }}" class="text-decoration-none">
                <div class="stat-card bg-success-gradient">
                    <div class="stat-icon"><i class="bi bi-cart-check"></i></div>
                    <div class="stat-label">Total Ventes</div>
                    <div class="stat-number">{{ \App\Models\Vente::count() }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.ventes.index') }}" class="text-decoration-none">
                <div class="stat-card bg-primary-gradient">
                    <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
                    <div class="stat-label">Chiffre d'affaires</div>
                    <div class="stat-number">{{ number_format(\App\Models\Vente::sum('total'), 0, ',', ' ') }} FC</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Commandes en cours -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header card-header-gradient-warning">
                    <i class="bi bi-clock-history"></i> Commandes en cours
                    <span class="badge bg-light text-dark ms-2">{{ $commandes_en_cours->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Facture</th>
                                    <th>Client</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($commandes_en_cours as $commande)
                                <tr>
                                    <td><span class="badge badge-primary">{{ $commande->num_facture }}</span></td>
                                    <td>{{ $commande->client }}</td>
                                    <td>{{ number_format($commande->total, 0, ',', ' ') }} FC</td>
                                    <td>
                                        <span class="badge bg-{{ $commande->statut == 'en_attente' ? 'warning' : 'info' }}">
                                            {{ $commande->statut }}
                                        </span>
                                    </td>
                                    <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">Aucune commande en cours</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
