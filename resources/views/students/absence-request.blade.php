@extends('layouts.app')

@section('title', 'Demander une absence')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-modern animate">
            <div class="card-header-modern">
                <h5 class="card-title mb-0">📋 Demande d'absence</h5>
            </div>
            
            <form action="{{ route('absences.request') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cours concerné (optionnel)</label>
                        <select name="course_id" class="form-select">
                            <option value="">-- Tous les cours --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Motif *</label>
                        <select name="type" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="maladie">🤒 Maladie</option>
                            <option value="famille">👨‍👩‍‍👦 Raison familiale</option>
                            <option value="personnel">📄 Raison personnelle</option>
                            <option value="autre">📝 Autre</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date de début *</label>
                        <input type="date" name="start_date" class="form-control" required max="{{ date('Y-m-d') }}">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date de fin (optionnel)</label>
                        <input type="date" name="end_date" class="form-control" min="{{ date('Y-m-d') }}">
                        <small class="text-muted">Laisser vide pour une absence d'un jour</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description détaillée *</label>
                    <textarea name="reason" class="form-control" rows="4" required placeholder="Expliquez brièvement la raison de votre absence..."></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Justificatif (optionnel)</label>
                    <input type="file" name="justificatif" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Certificat médical, document officiel... (Max 2MB)</small>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-modern">
                        <i class="bi bi-send"></i> Envoyer la demande
                    </button>
                    <a href="{{ route('absences.index') }}" class="btn btn-outline-modern">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection