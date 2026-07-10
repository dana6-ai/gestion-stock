@extends('auth.layouts.admin')

@section('title', 'Produits')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">📦 Produits</h1>
            <p class="text-muted">Gestion du catalogue</p>
        </div>
        <a href="{{ route('admin.produits.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau produit
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Stock</th>
                            <th>Statut</th>
                            <th>Prix Vente</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produits as $p)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $p->code_produit }}</span></td>
                            <td><strong>{{ $p->nom }}</strong></td>
                            <td>{{ $p->categorie ?? '-' }}</td>
                            <td class="fw-bold">{{ $p->quantite_stock }}</td>
                            <td>
                                @if($p->quantite_stock <= 0)
                                    <span class="badge bg-danger">Rupture</span>
                                @elseif($p->quantite_stock <= $p->seuil_alerte)
                                    <span class="badge bg-warning">Alerte</span>
                                @else
                                    <span class="badge bg-success">Normal</span>
                                @endif
                            </td>
                            <td>{{ number_format($p->prix_vente, 0, ',', ' ') }} FC</td>
                            <td>
                                <a href="{{ route('admin.produits.edit', $p) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.produits.destroy', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Confirmer ?')"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4"><i class="bi bi-box fs-1 d-block text-muted"></i><p class="text-muted">Aucun produit</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
