@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="glass-card" style="max-width:450px;width:100%">
        <div class="text-center mb-4">
            <div class="school-logo mx-auto mb-3" style="width:70px;height:70px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:50%;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-shield-lock text-white" style="font-size:1.8rem"></i>
            </div>
            <h4 class="fw-bold" style="color:#1e3c72">🔐 Mot de passe oublié ?</h4>
            <p class="text-muted mb-0">Entrez votre email pour recevoir un lien de réinitialisation</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label-school">📧 Email</label>
                <input type="email" name="email" class="form-control form-control-school @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" required autofocus placeholder="votre@email.com">
                @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn btn-school btn-primary-school w-100">
                <i class="bi bi-send"></i> Envoyer le lien
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-decoration-none" style="color:#667eea">
                <i class="bi bi-arrow-left"></i> Retour à la connexion
            </a>
        </div>
    </div>
</div>
@endsection