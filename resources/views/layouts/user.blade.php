<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Boutique')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== DESIGN COMPLET ===== */
        :root {
            --primary: #6C3CE1;
            --primary-dark: #5A2FC7;
            --primary-light: #8B6BE8;
            --primary-bg: #F8F6FF;
            --white: #FFFFFF;
            --gray-light: #F5F5F5;
            --gray: #E8E8E8;
            --text-dark: #1A1A2E;
            --text-gray: #6B7280;
            --shadow: 0 2px 12px rgba(108, 60, 225, 0.08);
            --shadow-hover: 0 8px 30px rgba(108, 60, 225, 0.15);
            --radius: 12px;
            --radius-sm: 8px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #F7F5FA;
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: var(--white) !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            padding: 12px 0;
            border-bottom: 2px solid var(--primary-bg);
        }

        .navbar-custom .navbar-brand {
            color: var(--primary) !important;
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: -0.5px;
        }

        .navbar-custom .navbar-brand i {
            color: var(--primary);
            margin-right: 10px;
        }

        .navbar-custom .nav-link {
            color: var(--text-gray) !important;
            font-weight: 500;
            padding: 8px 18px !important;
            border-radius: var(--radius-sm);
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .navbar-custom .nav-link i {
            margin-right: 8px;
            color: var(--text-gray);
            transition: 0.2s;
        }

        .navbar-custom .nav-link:hover {
            color: var(--primary) !important;
            background: var(--primary-bg);
        }

        .navbar-custom .nav-link:hover i {
            color: var(--primary);
        }

        .navbar-custom .nav-link.active {
            color: var(--primary) !important;
            background: var(--primary-bg);
            font-weight: 600;
        }

        .navbar-custom .nav-link.active i {
            color: var(--primary);
        }

        .navbar-custom .dropdown-menu {
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-hover);
            padding: 8px 0;
            min-width: 250px;
            background: var(--white);
        }

        .navbar-custom .dropdown-item {
            padding: 10px 24px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-dark);
            transition: 0.2s;
        }

        .navbar-custom .dropdown-item i {
            margin-right: 12px;
            width: 20px;
            color: var(--text-gray);
        }

        .navbar-custom .dropdown-item:hover {
            background: var(--primary-bg);
            color: var(--primary);
        }

        .navbar-custom .dropdown-item:hover i {
            color: var(--primary);
        }

        .navbar-custom .dropdown-divider {
            margin: 6px 0;
            border-color: var(--gray);
        }

        .navbar-custom .dropdown-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-gray);
            padding: 8px 24px;
            font-weight: 600;
        }

        .cart-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #EF4444;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.65rem;
            font-weight: 700;
            border: 2px solid var(--white);
        }

        .admin-badge {
            background: #EF4444;
            color: white;
            font-size: 0.55rem;
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: 6px;
            font-weight: 600;
        }

        /* ===== PRODUCT CARDS ===== */
        .product-card {
            background: var(--white);
            border-radius: var(--radius);
            border: 1px solid var(--gray);
            padding: 20px;
            transition: all 0.3s;
            height: 100%;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-light);
        }

        .product-card .product-image {
            width: 100%;
            height: 160px;
            background: var(--primary-bg);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .product-card .product-image i {
            font-size: 3rem;
            color: var(--primary);
        }

        .product-card .product-name {
            font-weight: 600;
            font-size: 1rem;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .product-card .product-category {
            font-size: 0.8rem;
            color: var(--text-gray);
        }

        .product-card .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin: 8px 0;
        }

        .product-card .product-stock {
            font-size: 0.8rem;
            font-weight: 500;
        }

        .product-card .badge-stock {
            background: #D1FAE5;
            color: #065F46;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .product-card .badge-out {
            background: #FEE2E2;
            color: #991B1B;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .product-card .btn-buy {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
            width: 100%;
        }

        .product-card .btn-buy:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .product-card .btn-buy:disabled {
            background: var(--gray);
            color: var(--text-gray);
            cursor: not-allowed;
            transform: none;
        }

        /* ===== CART CARD ===== */
        .cart-item {
            border-bottom: 1px solid var(--gray);
            padding: 16px 0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item .item-name {
            font-weight: 600;
            color: var(--text-dark);
        }

        .cart-item .item-price {
            font-weight: 600;
            color: var(--primary);
        }

        .cart-total {
            background: var(--primary-bg);
            padding: 20px;
            border-radius: var(--radius);
        }

        .cart-total .total-label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1.1rem;
        }

        .cart-total .total-price {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.5rem;
        }

        /* ===== BUTTONS ===== */
        .btn {
            border-radius: var(--radius-sm);
            padding: 10px 28px;
            font-weight: 600;
            transition: all 0.2s;
            border: none;
            font-size: 0.9rem;
            letter-spacing: 0.2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            color: white;
        }

        .btn-success {
            background: #10B981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
            color: white;
        }

        .btn-danger {
            background: #EF4444;
            color: white;
        }

        .btn-danger:hover {
            background: #DC2626;
            color: white;
        }

        .btn-secondary {
            background: var(--gray-light);
            color: var(--text-dark);
        }

        .btn-secondary:hover {
            background: var(--gray);
            color: var(--text-dark);
        }

        .btn-sm {
            padding: 6px 16px;
            font-size: 0.8rem;
        }

        /* ===== BADGES ===== */
        .badge {
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge-success {
            background: #D1FAE5;
            color: #065F46;
        }

        .badge-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .badge-warning {
            background: #FEF3C7;
            color: #92400E;
        }

        .badge-primary {
            background: var(--primary-bg);
            color: var(--primary);
        }

        /* ===== TABLES ===== */
        .table-custom {
            border-radius: var(--radius);
            overflow: hidden;
            margin-bottom: 0;
        }

        .table-custom thead th {
            background: var(--primary-bg);
            color: var(--text-dark);
            border: none;
            padding: 14px 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--gray);
        }

        .table-custom tbody td {
            padding: 14px 20px;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray);
        }

        .table-custom tbody tr:hover {
            background: var(--primary-bg);
        }

        /* ===== FORMULAIRES ===== */
        .form-control, .form-select {
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            border: 2px solid var(--gray);
            transition: 0.2s;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(108, 60, 225, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--gray);
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-weight: 700;
            color: var(--text-dark);
        }

        .empty-state p {
            color: var(--text-gray);
        }

        /* ===== FOOTER ===== */
        .footer-custom {
            background: var(--white);
            border-top: 2px solid var(--primary-bg);
            padding: 24px 0;
            margin-top: 50px;
        }

        .footer-custom .footer-link {
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .footer-custom .footer-link:hover {
            color: var(--primary);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in-up {
            animation: fadeInUp 0.5s ease;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .product-card .product-image { height: 120px; }
            .product-card .product-price { font-size: 1.1rem; }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--gray-light); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary-dark); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('utilisateur.produits.index') }}">
                <i class="bi bi-shop"></i> Ma Boutique
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            @if(Auth::user()->email == 'admin@admin.com')
                                <span class="admin-badge">Admin</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <!-- Section Navigation -->
                            <li class="dropdown-header">🏠 Navigation</li>
                            <li>
                                <a class="dropdown-item" href="{{ route('utilisateur.produits.index') }}">
                                    <i class="bi bi-shop"></i> Retour à la boutique
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            
                            <!-- Section Utilisateur -->
                            <li class="dropdown-header">👤 Mon Compte</li>
                            <li>
                                <a class="dropdown-item" href="{{ route('utilisateur.profil') }}">
                                    <i class="bi bi-person"></i> Mon Profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('utilisateur.commandes') }}">
                                    <i class="bi bi-clock-history"></i> Mes Commandes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('utilisateur.panier') }}">
                                    <i class="bi bi-cart"></i> Mon Panier
                                    @php $cart_count = session('cart') ? count(session('cart')) : 0; @endphp
                                    @if($cart_count > 0)
                                        <span class="badge bg-danger ms-2">{{ $cart_count }}</span>
                                    @endif
                                </a>
                            </li>
                            
                            <!-- Section Admin (visible uniquement pour admin) -->
                            @if(Auth::user()->email == 'admin@admin.com')
                            <li><hr class="dropdown-divider"></li>
                            <li class="dropdown-header">⚙️ Administration</li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.produits.index') }}">
                                    <i class="bi bi-box"></i> Produits
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.achats.index') }}">
                                    <i class="bi bi-cart-plus"></i> Achats
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.ventes.index') }}">
                                    <i class="bi bi-cart-check"></i> Ventes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.inventaire.index') }}">
                                    <i class="bi bi-clipboard-data"></i> Inventaire
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.mouvements.index') }}">
                                    <i class="bi bi-arrow-left-right"></i> Mouvements
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                    <i class="bi bi-people"></i> Utilisateurs
                                </a>
                            </li>
                            @endif
                            
                            <!-- Déconnexion -->
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}" 
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>

    <footer class="footer-custom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted small">
                        <i class="bi bi-shop"></i> Ma Boutique - Système de gestion de stock
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="footer-link me-3">À propos</a>
                    <a href="#" class="footer-link me-3">Contact</a>
                    <a href="#" class="footer-link">&copy; {{ date('Y') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
