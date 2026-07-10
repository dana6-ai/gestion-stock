@extends('layouts.user')

@section('title', 'Nos Produits')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold" style="color: #1A1A2E;">🛍️ Nos Produits</h1>
            <p class="text-muted">Découvrez notre catalogue de produits disponibles</p>
        </div>
        <div>
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control" style="border-radius: 8px 0 0 8px; border-right: none;" 
                       placeholder="🔍 Rechercher..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary" style="border-radius: 0 8px 8px 0; padding: 10px 20px;">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    @if($categories->isNotEmpty())
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('utilisateur.produits.index') }}" class="btn btn-primary btn-sm">Tous</a>
            @foreach($categories as $categorie)
                <a href="{{ route('utilisateur.produits.index', ['categorie' => $categorie]) }}" 
                   class="btn btn-secondary btn-sm">{{ $categorie }}</a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Message d'erreur global -->
    <div id="global-error" class="alert alert-danger d-none">
        <i class="bi bi-exclamation-circle-fill"></i> 
        <span id="global-error-message"></span>
    </div>

    <div class="row g-4">
        @forelse($produits as $produit)
        <div class="col-md-3 col-sm-6">
            <div class="product-card text-center">
                <div class="product-image">
                    <i class="bi bi-box"></i>
                </div>
                <div>
                    <span class="badge badge-primary">{{ $produit->categorie ?? 'Général' }}</span>
                </div>
                <h5 class="product-name mt-2">{{ $produit->nom }}</h5>
                <p class="product-category">{{ Str::limit($produit->description ?? '', 50) }}</p>
                <div class="product-price">{{ number_format($produit->prix_vente, 0, ',', ' ') }} FC</div>
                <div class="product-stock mt-2">
                    @if($produit->quantite_stock > 0)
                        <span class="badge-stock"><i class="bi bi-check-circle"></i> En stock ({{ $produit->quantite_stock }})</span>
                    @else
                        <span class="badge-out"><i class="bi bi-x-circle"></i> Rupture de stock</span>
                    @endif
                </div>
                <div class="mt-3">
                    @if($produit->quantite_stock > 0)
                        <button onclick="ajouterPanier({{ $produit->id }})" class="btn-buy" id="btn-{{ $produit->id }}">
                            <i class="bi bi-cart-plus"></i> Ajouter
                        </button>
                    @else
                        <button class="btn-buy" disabled style="opacity: 0.6; cursor: not-allowed;">
                            <i class="bi bi-x-circle"></i> Rupture de stock
                        </button>
                    @endif
                </div>
                @if($produit->quantite_stock <= 0)
                    <div class="mt-2">
                        <small class="text-danger">
                            <i class="bi bi-exclamation-triangle"></i> Produit indisponible
                        </small>
                    </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-box"></i>
                <h3>Aucun produit disponible</h3>
                <p class="text-muted">Revenez plus tard, de nouveaux produits arrivent bientôt !</p>
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
    </div>
</div>

<script>
function ajouterPanier(produitId) {
    const btn = document.getElementById('btn-' + produitId);
    const originalText = btn.innerHTML;
    
    // Désactiver le bouton et afficher le chargement
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Chargement...';
    
    // Cacher l'erreur globale
    document.getElementById('global-error').classList.add('d-none');
    
    fetch('{{ route("utilisateur.panier.ajouter") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            produit_id: produitId,
            quantite: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        
        if (data.success) {
            // Mettre à jour le badge du panier
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = data.cart_count;
            }
            
            // Afficher un message de succès
            showMessage('success', '✅ ' + data.message);
        } else {
            // Afficher l'erreur
            showMessage('danger', '❌ ' + data.error);
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        showMessage('danger', '❌ Une erreur est survenue. Veuillez réessayer.');
        console.error('Erreur:', error);
    });
}

function showMessage(type, message) {
    const errorDiv = document.getElementById('global-error');
    const errorMessage = document.getElementById('global-error-message');
    
    errorDiv.className = 'alert alert-' + type + ' alert-dismissible fade show';
    errorDiv.classList.remove('d-none');
    errorMessage.textContent = message;
    
    // Ajouter un bouton de fermeture
    if (!document.querySelector('.btn-close')) {
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'btn-close';
        closeBtn.setAttribute('data-bs-dismiss', 'alert');
        closeBtn.onclick = function() {
            errorDiv.classList.add('d-none');
        };
        errorDiv.appendChild(closeBtn);
    }
    
    // Faire disparaître après 5 secondes
    setTimeout(() => {
        errorDiv.classList.add('d-none');
    }, 5000);
}
</script>
@endsection
