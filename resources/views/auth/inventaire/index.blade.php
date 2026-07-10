@extends('auth.layouts.admin')

@section('title', 'Dashboard Inventaire')

@section('content')
<div class="fade-in-up">
    <div>
        <h1 class="h2">📊 Dashboard Inventaire</h1>
        <p class="text-muted">État global du stock de l'entreprise</p>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-primary-gradient">
                <div class="stat-icon"><i class="bi bi-box"></i></div>
                <div class="stat-label">Total Produits</div>
                <div class="stat-number">{{ \App\Models\Produit::count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-success-gradient">
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                <div class="stat-label">En Stock</div>
                <div class="stat-number">{{ \App\Models\Produit::where('quantite_stock', '>', 0)->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-warning-gradient">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div class="stat-label">Alerte</div>
                <div class="stat-number">{{ \App\Models\Produit::where('quantite_stock', '>', 0)->whereColumn('quantite_stock', '<=', 'seuil_alerte')->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-danger-gradient">
                <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                <div class="stat-label">Rupture</div>
                <div class="stat-number">{{ \App\Models\Produit::where('quantite_stock', '<=', 0)->count() }}</div>
            </div>
        </div>
    </div>

    <!-- Formulaire d'ajustement -->
    <div class="card card-custom mb-4">
        <div class="card-header card-header-gradient-primary">
            <i class="bi bi-pencil"></i> Ajuster un produit
        </div>
        <div class="card-body">
            <form action="{{ route('admin.inventaire.ajuster') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Produit *</label>
                        <select name="produit_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($produits as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->code_produit }} - {{ $p->nom }} (Stock: {{ $p->quantite_stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Nouvelle quantité *</label>
                        <input type="number" name="nouvelle_quantite" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Motif</label>
                        <input type="text" name="motif" class="form-control" placeholder="Raison">
                    </div>
                    <div class="col-md-1 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des produits -->
    <div class="card card-custom">
        <div class="card-header card-header-gradient-success">
            <i class="bi bi-list"></i> État du stock
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom</th>
                            <th>Stock</th>
                            <th>Seuil</th>
                            <th>Statut</th>
                            <th>Valeur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produits as $p)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $p->code_produit }}</span></td>
                            <td><strong>{{ $p->nom }}</strong></td>
                            <td class="fw-bold">{{ $p->quantite_stock }}</td>
                            <td>{{ $p->seuil_alerte }}</td>
                            <td>
                                @if($p->quantite_stock <= 0)
                                    <span class="badge badge-danger">Rupture</span>
                                @elseif($p->quantite_stock <= $p->seuil_alerte)
                                    <span class="badge badge-warning">Alerte</span>
                                @else
                                    <span class="badge badge-success">Normal</span>
                                @endif
                            </td>
                            <td>{{ number_format($p->quantite_stock * $p->prix_achat, 0, ',', ' ') }} FC</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucun produit</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
