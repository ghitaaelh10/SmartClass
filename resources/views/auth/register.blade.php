@extends('layouts.app')
@section('title', 'Inscription')
@section('content')

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card-modern animate">
                <div class="text-center mb-4">
                    <div style="width:64px;height:64px;background:var(--secondary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                        <i class="bi bi-person-plus-fill text-white fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Créer un compte</h4>
                    <p class="text-muted small">Rejoignez SmartClass</p>
                </div>
                @if($errors->any())
                    <div class="alert-modern alert-danger mb-4">
                        <i class="bi bi-exclamation-circle me-2"></i>Veuillez corriger les erreurs ci-dessous.
                    </div>
                @endif
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" id="roleSelect" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="student" {{ old('role')=='student'?'selected':'' }}>🎓 Étudiant</option>
                            <option value="teacher" {{ old('role')=='teacher'?'selected':'' }}>👨‍🏫 Enseignant</option>
                            <option value="parent" {{ old('role')=='parent'?'selected':'' }}>👨‍👩‍👧 Parent</option>
                        </select>
                    </div>
                    <div id="parentField" class="mb-3 p-3 rounded-3" style="background:var(--background);display:none">
                        <label class="form-label">Parent (optionnel)</label>
                        <select name="parent_id" class="form-select">
                            <option value="">-- Aucun --</option>
                            @foreach(\App\Models\User::where('role','parent')->get() as $p)
                                <option value="{{ $p->id }}" {{ old('parent_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="photoField" class="mb-3 p-3 rounded-3" style="background:var(--background);display:none">
                        <label class="form-label">Photo de profil</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF (Max 2MB)</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirmation</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-modern w-100 mb-3">
                        <i class="bi bi-person-check"></i> Créer mon compte
                    </button>
                </form>
                <div class="text-center">
                    <p class="mb-0 text-muted small">Déjà un compte ? <a href="{{ route('login') }}" class="fw-medium">Se connecter</a></p>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
        document.getElementById('roleSelect').addEventListener('change', function() {
            const show = this.value === 'student';
            document.getElementById('parentField').style.display = show ? 'block' : 'none';
            document.getElementById('photoField').style.display = show ? 'block' : 'none';
        });
        </script>
    @endpush
@endsection