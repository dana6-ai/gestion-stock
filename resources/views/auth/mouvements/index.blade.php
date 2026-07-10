@extends('auth.layouts.admin')

@section('title', 'Dashboard Mouvements')

@section('content')
<div class="fade-in-up">
    <div>
        <h1 class="h2">📊 Dashboard Mouvements de stock</h1>
        <p class="text-muted">Traçabilité complète des opérations</p>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-success-gradient">
                <div class="stat-icon"><i class="bi bi-arrow-down"></i></div>
                <div class="stat-label">Entrées</div>
                <div class="stat-number">{{ \App\Models\MouvementStock::where('type_mouvement', 'entree')->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-danger-gradient">
                <div class="stat-icon"><i class="bi bi-arrow-up"></i></div>
                <div class="stat-label">Sorties</div>
                <div class="stat-number">{{ \App\Models\MouvementStock::where('type_mouvement', 'sortie')->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-warning-gradient">
                <div class="stat-icon"><i class="bi bi-arrow-left-right"></i></div>
                <div class="stat-label">Ajustements</div>
                <div class="stat-number">{{ \App\Models\MouvementStock::where('type_mouvement', 'ajustement')->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-primary-gradient">
                <div class="stat-icon"><i class="bi bi-clock"></i></div>
                <div class="stat-label">Total</div>
                <div class="stat-number">{{ \App\Models\MouvementStock::count() }}</div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card card-custom mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-4">
                    <label class="form-label">Produit</label>
                    <select name="produit_id" class="form-select">
                        <option value="">Tous</option>
                        @foreach($produits as $p)
                            <option value="{{ $p->id }}" {{ request('produit_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="type_mouvement" class="form-select">
                        <option value="">Tous</option>
                        <option value="entree" {{ request('type_mouvement') == 'entree' ? 'selected' : '' }}>Entrée</option>
                        <option value="sortie" {{ request('type_mouvement') == 'sortie' ? 'selected' : '' }}>Sortie</option>
                        <option value="ajustement" {{ request('type_mouvement') == 'ajustement' ? 'selected' : '' }}>Ajustement</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('admin.mouvements.index') }}" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des mouvements -->
    <div class="card card-custom">
        <div class="card-header card-header-gradient-primary">
            <i class="bi bi-list"></i> Historique des mouvements
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th>Type</th>
                            <th>Origine</th>
                            <th>Qté</th>
                            <th>Avant</th>
                            <th>Après</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mouvements as $m)
                        <tr>
                            <td>{{ $m->id }}</td>
                            <td>{{ $m->produit->nom ?? 'N/A' }}</td>
                            <td>
                                @if($m->type_mouvement == 'entree')
                                    <span class="badge badge-success">Entrée</span>
                                @elseif($m->type_mouvement == 'sortie')
                                    <span class="badge badge-danger">Sortie</span>
                                @else
                                    <span class="badge badge-warning">Ajust.</span>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $m->origine }}</span></td>
                            <td>{{ $m->quantite }}</td>
                            <td>{{ $m->quantite_avant }}</td>
                            <td>{{ $m->quantite_apres }}</td>
                            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Aucun mouvement</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
