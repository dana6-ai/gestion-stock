@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow border-0" style="border-radius: 16px; background: #ffffff;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div style="width: 64px; height: 64px; background: #F8F6FF; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                            <i class="bi bi-box-seam" style="font-size: 2rem; color: #6C3CE1;"></i>
                        </div>
                        <h4 style="font-weight: 700; color: #1A1A2E;">Connexion</h4>
                        <p style="color: #6B7280; font-size: 0.9rem;">Connectez-vous à votre espace</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label" style="font-weight: 600; color: #1A1A2E;">Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                   placeholder="exemple@email.com" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label" style="font-weight: 600; color: #1A1A2E;">Mot de passe</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="current-password"
                                   placeholder="••••••••" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                                       style="border-radius: 4px; border: 2px solid #E8E8E8;">
                                <label class="form-check-label" for="remember" style="font-size: 0.85rem; color: #6B7280;">
                                    Se souvenir de moi
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none" href="{{ route('password.request') }}" 
                                   style="font-size: 0.85rem; color: #6C3CE1; font-weight: 500;">
                                    Mot de passe oublié ?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn w-100" 
                                style="background: #6C3CE1; color: white; font-weight: 600; padding: 12px; border-radius: 8px; transition: 0.3s;">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </button>

                        @if (Route::has('register'))
                            <div class="text-center mt-3">
                                <p style="font-size: 0.85rem; color: #6B7280;">
                                    Pas encore de compte ? 
                                    <a href="{{ route('register') }}" class="text-decoration-none" style="color: #6C3CE1; font-weight: 600;">
                                        S'inscrire
                                    </a>
                                </p>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .min-vh-100 { min-height: 100vh; }
    .form-control:focus {
        border-color: #6C3CE1 !important;
        box-shadow: 0 0 0 4px rgba(108, 60, 225, 0.1) !important;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(108, 60, 225, 0.3);
    }
    .card {
        box-shadow: 0 4px 24px rgba(0,0,0,0.06) !important;
    }
</style>
@endsection
