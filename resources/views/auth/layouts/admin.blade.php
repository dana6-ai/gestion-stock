<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion de Stock')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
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
            min-width: 220px;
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

        .admin-badge {
            background: #EF4444;
            color: white;
            font-size: 0.55rem;
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: 6px;
            font-weight: 600;
        }

        .stat-card {
            border-radius: var(--radius);
            padding: 24px 28px;
            background: var(--white);
            border: 1px solid var(--gray);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: block;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary);
            opacity: 0;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-light);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card .stat-icon {
            font-size: 2rem;
            color: var(--primary);
            background: var(--primary-bg);
            width: 52px;
            height: 52px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            float: right;
        }

        .stat-card .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 8px 0 4px;
            letter-spacing: -0.5px;
        }

        .stat-card .stat-label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-custom {
            border: none;
            border-radius: var(--radius);
            background: var(--white);
            box-shadow: var(--shadow);
            margin-bottom: 24px;
            overflow: hidden;
            border: 1px solid var(--gray);
            transition: 0.3s;
        }

        .card-custom:hover {
            box-shadow: var(--shadow-hover);
        }

        .card-custom .card-header {
            border: none;
            padding: 16px 24px;
            font-weight: 600;
            font-size: 1rem;
            background: var(--primary-bg);
            color: var(--text-dark);
            border-bottom: 1px solid var(--gray);
        }

        .card-custom .card-header i {
            margin-right: 10px;
            color: var(--primary);
        }

        .card-custom .card-body {
            padding: 20px 24px;
        }

        .card-custom .card-footer {
            background: var(--white);
            border-top: 1px solid var(--gray);
            padding: 12px 24px;
        }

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

        .btn-warning {
            background: #F59E0B;
            color: white;
        }

        .btn-warning:hover {
            background: #D97706;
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

        .badge {
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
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
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .table-custom tbody tr {
            transition: 0.2s;
        }

        .table-custom tbody tr:hover {
            background: var(--primary-bg);
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .table-responsive {
            border-radius: var(--radius);
            overflow: hidden;
        }

        .form-control, .form-select {
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            border: 2px solid var(--gray);
            transition: all 0.2s;
            font-size: 0.9rem;
            background: var(--white);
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

        .alert {
            border: none;
            border-radius: var(--radius);
            padding: 16px 20px;
            font-weight: 500;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
        }

        .alert-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .alert-warning {
            background: #FEF3C7;
            color: #92400E;
        }

        .alert-info {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .pagination .page-link {
            border: none;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            margin: 0 4px;
            color: var(--text-dark);
            font-weight: 500;
            transition: 0.2s;
            background: var(--white);
        }

        .pagination .page-link:hover {
            background: var(--primary-bg);
            color: var(--primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            color: white;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in-up {
            animation: fadeInUp 0.5s ease;
        }

        @media (max-width: 768px) {
            .stat-card .stat-number { font-size: 1.8rem; }
            .stat-card .stat-icon { width: 44px; height: 44px; font-size: 1.5rem; }
            .card-custom .card-header { padding: 14px 18px; }
            .card-custom .card-body { padding: 16px 18px; }
        }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--gray-light); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary-dark); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-box-seam"></i> Gestion Stock
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.tableau-bord') ? 'active' : '' }}" 
                           href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.produits.*') ? 'active' : '' }}" 
                           href="{{ route('admin.produits.index') }}">
                            <i class="bi bi-box"></i> Produits
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.achats.*') ? 'active' : '' }}" 
                           href="{{ route('admin.achats.index') }}">
                            <i class="bi bi-cart-plus"></i> Achats
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.ventes.*') ? 'active' : '' }}" 
                           href="{{ route('admin.ventes.index') }}">
                            <i class="bi bi-cart-check"></i> Ventes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.inventaire.*') ? 'active' : '' }}" 
                           href="{{ route('admin.inventaire.index') }}">
                            <i class="bi bi-clipboard-data"></i> Inventaire
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.mouvements.*') ? 'active' : '' }}" 
                           href="{{ route('admin.mouvements.index') }}">
                            <i class="bi bi-arrow-left-right"></i> Mouvements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
                           href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people"></i> Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('utilisateur.produits.index') }}" target="_blank">
                            <i class="bi bi-shop"></i> Boutique
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            <span class="admin-badge">Admin</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('utilisateur.profil') }}"><i class="bi bi-person"></i> Mon Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
