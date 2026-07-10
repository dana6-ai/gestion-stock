@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow border-0" style="border-radius: 16px; background: #ffffff;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div style="width: 64px; height: 64px; background: #F8F6FF; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                            <i class="bi bi-person-plus" style="font-size: 2rem; color: #6C3CE1;"></i>
                        </div>
                        <h4 style="font-weight: 700; color: #1A1A2E;">Inscription</h4>
                        <p style="color: #6B7280; font-size: 0.9rem;">Créez votre compte</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label" style="font-weight: 600; color: #1A1A2E;">Nom complet</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                   placeholder="Jean Dupont" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label" style="font-weight: 600; color: #1A1A2E;">Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required autocomplete="email"
                                   placeholder="exemple@email.com" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telephone" class="form-label" style="font-weight: 600; color: #1A1A2E;">Téléphone</label>
                            <input id="telephone" type="text" class="form-control" 
                                   name="telephone" value="{{ old('telephone') }}"
                                   placeholder="+243 812 345 678" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                        </div>

                        <div class="mb-3">
                            <label for="adresse" class="form-label" style="font-weight: 600; color: #1A1A2E;">Adresse</label>
                            <input id="adresse" type="text" class="form-control" 
                                   name="adresse" value="{{ old('adresse') }}"
                                   placeholder="Kinshasa, RDC" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label" style="font-weight: 600; color: #1A1A2E;">Mot de passe</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="new-password"
                                   placeholder="••••••••" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label" style="font-weight: 600; color: #1A1A2E;">Confirmer le mot de passe</label>
                            <input id="password-confirm" type="password" class="form-control" 
                                   name="password_confirmation" required autocomplete="new-password"
                                   placeholder="••••••••" style="border-radius: 8px; padding: 12px 16px; border: 2px solid #E8E8E8;">
                        </div>

                        <button type="submit" class="btn w-100" 
                                style="background: #6C3CE1; color: white; font-weight: 600; padding: 12px; border-radius: 8px; transition: 0.3s;">
                            <i class="bi bi-person-plus"></i> S'inscrire
                        </button>

                        <div class="text-center mt-3">
                            <p style="font-size: 0.85rem; color: #6B7280;">
                                Déjà un compte ? 
                                <a href="{{ route('login') }}" class="text-decoration-none" style="color: #6C3CE1; font-weight: 600;">
                                    Se connecter
                                </a>
                            </p>
                        </div>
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
