@extends('layouts.user')

@section('title', 'Mes Commandes')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold" style="color: #1A1A2E;">📦 Mes Commandes</h1>
            <p class="text-muted">Historique de vos achats</p>
        </div>
    </div>

    @if($ventes->isEmpty())
    <div class="empty-state">
        <i class="bi bi-box-seam"></i>
        <h3>Aucune commande passée</h3>
        <p class="text-muted">Votre historique de commandes est vide</p>
        <a href="{{ route('utilisateur.produits.index') }}" class="btn btn-primary mt-3">
            <i class="bi bi-shop"></i> Faire des achats
        </a>
    </div>
    @else
    <div class="card" style="border: 1px solid #E8E8E8; border-radius: 12px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Facture</th>
                            <th>Produits</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Grouper les ventes par numéro de facture
                            $grouped = $ventes->groupBy('num_facture');
                        @endphp
                        @foreach($grouped as $num_facture => $items)
                        <tr>
                            <td>
                                <span class="badge badge-primary">{{ $num_facture }}</span>
                            </td>
                            <td>
                                @foreach($items as $item)
                                    <span class="badge bg-secondary">{{ $item->produit->nom ?? 'N/A' }}</span>
                                    <small class="text-muted">x{{ $item->quantite }}</small>
                                    @if(!$loop->last)<br>@endif
                                @endforeach
                            </td>
                            <td class="fw-bold" style="color: #6C3CE1;">
                                {{ number_format($items->sum('total'), 0, ',', ' ') }} FC
                            </td>
                            <td>
                                <span class="badge bg-{{ $items->first()->statut == 'livre' ? 'success' : ($items->first()->statut == 'en_attente' ? 'warning' : 'secondary') }}">
                                    {{ $items->first()->statut }}
                                </span>
                            </td>
                            <td>{{ $items->first()->date_vente->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('utilisateur.facture', $items->first()) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-receipt"></i> Facture
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
        </div>
    </div>
    @endif
</div>
@endsection
