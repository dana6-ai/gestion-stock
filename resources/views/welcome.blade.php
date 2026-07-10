<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion de Stock</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            margin: 0;
        }
        .welcome-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 50px;
            max-width: 1100px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: fadeIn 0.6s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .welcome-card .icon { font-size: 4rem; color: #667eea; margin-bottom: 10px; }
        .welcome-card h1 { font-size: 2.8rem; font-weight: 700; color: #1F2937; margin-bottom: 10px; }
        .welcome-card .subtitle { color: #6B7280; font-size: 1.1rem; margin-bottom: 30px; }
        
        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 35px 0;
        }
        .feature {
            background: #F9FAFB;
            padding: 30px 20px;
            border-radius: 16px;
            border: 2px solid transparent;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
            text-align: center;
        }
        .feature:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.15);
        }
        .feature i { font-size: 2.5rem; color: #667eea; margin-bottom: 12px; display: block; }
        .feature h6 { font-weight: 600; color: #1F2937; margin-bottom: 5px; }
        .feature p { color: #6B7280; font-size: 0.9rem; margin: 0; }
        
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
            border: none;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.4);
            color: white;
        }
        .btn-register {
            border: 2px solid #667eea;
            color: #667eea;
            padding: 12px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
            background: transparent;
        }
        .btn-register:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }
        .btn-dashboard {
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
            border: none;
        }
        .btn-dashboard:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(16,185,129,0.4);
            color: white;
        }
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            color: #9CA3AF;
            font-size: 0.9rem;
        }
        @media (max-width: 992px) {
            .features {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 600px) {
            .welcome-card { padding: 30px 20px; }
            .welcome-card h1 { font-size: 2rem; }
            .features {
                grid-template-columns: 1fr;
            }
            .btn-group { flex-direction: column; align-items: center; }
            .btn-group a { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="welcome-card">
        <div class="icon"><i class="bi bi-box-seam"></i></div>
        <h1>Gestion de Stock</h1>
        <p class="subtitle">Système intelligent de gestion de stock d'entreprise</p>
        
        <div class="features">
            @auth
                <!-- Liens pour utilisateur connecté -->
                <a href="{{ route('admin.produits.index') }}" class="feature">
                    <i class="bi bi-box"></i>
                    <h6>Produits</h6>
                    <p>Gérez votre catalogue</p>
                </a>
                <a href="{{ route('admin.achats.index') }}" class="feature">
                    <i class="bi bi-cart-plus"></i>
                    <h6>Achats</h6>
                    <p>Fournisseurs &amp; commandes</p>
                </a>
                <a href="{{ route('admin.ventes.index') }}" class="feature">
                    <i class="bi bi-cart-check"></i>
                    <h6>Ventes</h6>
                    <p>Transactions clients</p>
                </a>
                <a href="{{ route('admin.inventaire.index') }}" class="feature">
                    <i class="bi bi-exclamation-triangle"></i>
                    <h6>Alertes</h6>
                    <p>Rupture de stock</p>
                </a>
            @else
                <!-- Liens pour utilisateur non connecté -->
                <div class="feature" onclick="window.location.href='{{ route('login') }}'">
                    <i class="bi bi-box"></i>
                    <h6>Produits</h6>
                    <p>Connectez-vous pour gérer</p>
                </div>
                <div class="feature" onclick="window.location.href='{{ route('login') }}'">
                    <i class="bi bi-cart-plus"></i>
                    <h6>Achats</h6>
                    <p>Connectez-vous pour gérer</p>
                </div>
                <div class="feature" onclick="window.location.href='{{ route('login') }}'">
                    <i class="bi bi-cart-check"></i>
                    <h6>Ventes</h6>
                    <p>Connectez-vous pour gérer</p>
                </div>
                <div class="feature" onclick="window.location.href='{{ route('login') }}'">
                    <i class="bi bi-exclamation-triangle"></i>
                    <h6>Alertes</h6>
                    <p>Connectez-vous pour gérer</p>
                </div>
            @endauth
        </div>
        
        <div class="btn-group">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-dashboard">
                        <i class="bi bi-speedometer2"></i> Tableau de bord
                    </a>
                    <a href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                       class="btn btn-danger">
                        <i class="bi bi-box-arrow-right"></i> Déconnexion
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i> Connexion
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-register">
                            <i class="bi bi-person-plus"></i> Inscription
                        </a>
                    @endif
                @endauth
            @endif
        </div>
        
        <div class="footer">
            <i class="bi bi-clock"></i> {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
