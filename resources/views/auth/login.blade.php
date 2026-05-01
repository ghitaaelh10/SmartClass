@extends('layouts.app')
@section('title', 'Connexion')
@section('content')

    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card-modern animate">
                <div class="text-center mb-4">
                    <div style="width:64px;height:64px;background:var(--primary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                        <i class="bi bi-box-arrow-in-right text-white fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Connexion</h4>
                    <p class="text-muted small">Accédez à votre espace</p>
                </div>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email 📧</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="votre@email.com">
                        @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe🔐</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="••••••••">
                        @error('password') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Se souvenir</label>
                    </div>
                    <button type="submit" class="btn btn-primary-modern w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Se connecter
                    </button>
                </form>
                <div class="text-center">
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none">Mot de passe oublié ?</a>
                    @endif
                    <p class="mt-3 mb-0 text-muted small">Pas de compte ? <a href="{{ route('register') }}" class="fw-medium">S'inscrire</a></p>
                </div>
            </div>
        </div>
    </div>
    
@endsection