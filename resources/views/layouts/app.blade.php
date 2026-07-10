<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Gestion de Stock') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #F7F5FA;
            min-height: 100vh;
        }
        .btn-primary {
            background: #6C3CE1;
            border: none;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #5A2FC7;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 60, 225, 0.3);
        }
        .card {
            border-radius: 16px;
            background: #ffffff;
            border: none;
            box-shadow: 0 2px 12px rgba(108, 60, 225, 0.06);
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #E8E8E8;
            padding: 12px 16px;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: #6C3CE1;
            box-shadow: 0 0 0 4px rgba(108, 60, 225, 0.1);
        }
        .form-label {
            font-weight: 600;
            color: #1A1A2E;
        }
        .min-vh-100 {
            min-height: 100vh;
        }
        .bg-light-violet {
            background: #F8F6FF;
        }
        .text-violet {
            color: #6C3CE1;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}" style="font-weight: 800; color: #6C3CE1;">
                    <i class="bi bi-box-seam" style="color: #6C3CE1;"></i> Gestion Stock
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}" style="font-weight: 500; color: #1A1A2E;">Connexion</a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}" style="font-weight: 500; color: #1A1A2E;">Inscription</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight: 500; color: #1A1A2E;">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Déconnexion
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
