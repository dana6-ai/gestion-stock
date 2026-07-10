@extends('layouts.user')

@section('title', 'Mon Panier')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold" style="color: #1A1A2E;">🛒 Mon Panier</h1>
            <p class="text-muted">Révisez vos articles avant de passer commande</p>
        </div>
    </div>

    @if(empty($panier))
    <div class="empty-state">
        <i class="bi bi-cart-x"></i>
        <h3>Votre panier est vide</h3>
        <p class="text-muted">Parcourez nos produits et ajoutez des articles</p>
        <a href="{{ route('utilisateur.produits.index') }}" class="btn btn-primary mt-3">
            <i class="bi bi-arrow-left"></i> Voir les produits
        </a>
    </div>
    @else
    <div id="panier-container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card" style="border: 1px solid #E8E8E8; border-radius: 12px;">
                    <div class="card-body" id="panier-items">
                        @foreach($panier as $id => $item)
                        <div class="cart-item row align-items-center" id="item-{{ $id }}">
                            <div class="col-md-5">
                                <h6 class="item-name">{{ $item['nom'] }}</h6>
                                <small class="text-muted">Stock disponible: <span id="stock-{{ $id }}">{{ $item['stock'] }}</span></small>
                            </div>
                            <div class="col-md-2">
                                <span class="item-price" id="prix-{{ $id }}">{{ number_format($item['prix'], 0, ',', ' ') }} FC</span>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary btn-sm" type="button" 
                                            onclick="updateQuantite({{ $id }}, -1)">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" class="form-control form-control-sm text-center" 
                                           id="qty_{{ $id }}"
                                           value="{{ $item['quantite'] }}" min="1" max="{{ $item['stock'] }}"
                                           onchange="updateQuantite({{ $id }}, 0)"
                                           style="max-width: 60px;">
                                    <button class="btn btn-outline-secondary btn-sm" type="button" 
                                            onclick="updateQuantite({{ $id }}, 1)">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <button onclick="supprimerItem({{ $id }})" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card" style="border: 1px solid #E8E8E8; border-radius: 12px; position: sticky; top: 20px;">
                    <div class="card-body">
                        <h5 class="fw-bold" style="color: #1A1A2E;">Résumé de la commande</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Sous-total</span>
                            <span class="fw-bold" id="sous-total">{{ number_format($total, 0, ',', ' ') }} FC</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Livraison</span>
                            <span class="text-success fw-bold">Gratuite</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="h5 fw-bold" style="color: #1A1A2E;">Total</span>
                            <span class="h5 fw-bold" style="color: #6C3CE1;" id="total-panier">{{ number_format($total, 0, ',', ' ') }} FC</span>
                        </div>

                        <form action="{{ route('utilisateur.commande.passer') }}" method="POST" id="commande-form">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Adresse de livraison *</label>
                                <input type="text" name="adresse_livraison" class="form-control" 
                                       value="{{ Auth::user()->adresse ?? '' }}" required 
                                       placeholder="Entrez votre adresse de livraison">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Téléphone *</label>
                                <input type="text" name="telephone" class="form-control" 
                                       value="{{ Auth::user()->telephone ?? '' }}" required
                                       placeholder="Entrez votre numéro de téléphone">
                            </div>
                            <button type="submit" class="btn btn-success w-100" id="btn-commander">
                                <i class="bi bi-check-circle"></i> Passer la commande
                            </button>
                        </form>

                        <a href="{{ route('utilisateur.produits.index') }}" class="btn btn-secondary w-100 mt-2">
                            <i class="bi bi-arrow-left"></i> Continuer les achats
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
// Variables pour éviter les appels multiples
let updateTimeout = null;

function updateQuantite(id, delta) {
    const input = document.getElementById('qty_' + id);
    let nouvelleQuantite = parseInt(input.value) + delta;
    
    if (delta === 0) {
        nouvelleQuantite = parseInt(input.value);
    }
    
    if (nouvelleQuantite < 1) return;
    
    const stockMax = parseInt(input.max);
    if (nouvelleQuantite > stockMax) {
        alert('Quantité maximale disponible: ' + stockMax);
        input.value = stockMax;
        return;
    }
    
    // Mettre à jour l'interface immédiatement
    input.value = nouvelleQuantite;
    
    // Annuler le timeout précédent
    if (updateTimeout) {
        clearTimeout(updateTimeout);
    }
    
    // Mettre à jour après un court délai (pour éviter les appels multiples)
    updateTimeout = setTimeout(() => {
        updatePanier(id, delta);
    }, 300);
}

function updatePanier(id, delta) {
    fetch('{{ route("utilisateur.panier.ajouter") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            produit_id: id, 
            quantite: delta 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le badge
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = data.cart_count;
            }
            
            // Mettre à jour le total
            const totalFormatted = formatNumber(data.cart_total);
            document.getElementById('sous-total').textContent = totalFormatted + ' FC';
            document.getElementById('total-panier').textContent = totalFormatted + ' FC';
        } else {
            alert('❌ ' + data.error);
            location.reload();
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('❌ Une erreur est survenue');
    });
}

function supprimerItem(id) {
    if (!confirm('Voulez-vous retirer cet article du panier ?')) return;
    
    fetch('{{ route("utilisateur.panier.supprimer") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            produit_id: id
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Supprimer l'élément du DOM
            const item = document.getElementById('item-' + id);
            if (item) {
                item.remove();
            }
            
            // Mettre à jour le badge
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = data.cart_count;
            }
            
            // Mettre à jour le total
            const totalFormatted = formatNumber(data.cart_total);
            document.getElementById('sous-total').textContent = totalFormatted + ' FC';
            document.getElementById('total-panier').textContent = totalFormatted + ' FC';
            
            // Si le panier est vide, recharger
            if (data.cart_count === 0) {
                location.reload();
            }
        } else {
            alert('❌ ' + data.error);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('❌ Une erreur est survenue');
    });
}

function formatNumber(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}

// Formulaire de commande
document.getElementById('commande-form')?.addEventListener('submit', function(e) {
    const btn = document.getElementById('btn-commander');
    
    // Vérifier si déjà en cours
    if (btn.disabled) {
        e.preventDefault();
        return;
    }
    
    const adresse = document.querySelector('input[name="adresse_livraison"]').value.trim();
    const telephone = document.querySelector('input[name="telephone"]').value.trim();
    
    if (!adresse || !telephone) {
        alert('Veuillez remplir tous les champs obligatoires.');
        e.preventDefault();
        return;
    }
    
    // Désactiver le bouton
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Traitement...';
});
</script>
@endsection
