@extends('layouts.app')
@section('title', 'Espace Parent')
@section('content')

    <div class="mt-4 pt-3 border-top">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Absences 📊</h6>
            <span class="badge-modern badge-secondary">{{ $child->absence_rate ?? 0 }}%</span>
        </div>
        <div class="progress" style="height:8px">
            <div class="progress-bar {{ ($child->absence_rate ?? 0) > 10 ? 'bg-danger' : 'bg-success' }}" 
                role="progressbar" 
                style="width:{{ min($child->absence_rate ?? 0, 100) }}%">
            </div>
        </div>
        <small class="text-muted">{{ $child->approvedAbsences->count() }} absence(s) validée(s)</small>
        <div class="mt-2">
            <a href="{{ route('absences.index') }}" class="small text-decoration-none">
                Voir les détails <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1">Espace Parents 👨‍👩‍👧</h4>
                <p class="text-muted small mb-0">Suivez les progrès de vos enfants</p>
            </div>
            <span class="badge-modern badge-parent">Parents</span>
        </div>
    </div>

    @if($children->count() > 0)
        @foreach($children as $child)
        <div class="card-modern mb-4 animate">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                @if($child->photo_path)
                    <img src="{{ asset('storage/'.$child->photo_path) }}" class="rounded-circle" width="56" height="56" style="object-fit:cover">
                @else
                    <span class="avatar avatar-green" style="width:56px;height:56px;font-size:1.25rem">{{ substr($child->name,0,1) }}</span>
                @endif
                <div>
                    <h5 class="fw-bold mb-0">{{ $child->name }}</h5>
                    <small class="text-muted">🎓 {{ $child->email }}</small>
                </div>
            </div>

            @if($child->courses->count() > 0)
                <h6 class="fw-bold mb-3">Notes 📊</h6>
                <div class="table-responsive">
                    <table class="table table-modern table-sm mb-0">
                        <thead>
                            <tr><th>Cours</th><th>Professeur</th><th>Note</th><th>Commentaire</th></tr>
                        </thead>
                        <tbody>
                            @foreach($child->courses as $course)
                                @php $grade = $course->grades()->where('student_id', $child->id)->first(); @endphp
                                <tr>
                                    <td class="fw-medium">{{ $course->name }}</td>
                                    <td class="small">{{ $course->teacher->name }}</td>
                                    <td>
                                        @if($grade)
                                            <span class="badge-modern badge-{{ $grade->score >= 10 ? 'success' : 'danger' }}">{{ $grade->score }}/20</span>
                                        @else
                                            <span class="badge-modern badge-secondary">-</span>
                                        @endif
                                    </td>
                                    <td class="small">{{ $grade ? $grade->comment : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted small"><i class="bi bi-info-circle me-1"></i>Aucun cours inscrit.</p>
            @endif
        </div>
        @endforeach
    @else
    
    <div class="card-modern text-center py-5 animate">
        <div style="width:64px;height:64px;background:var(--secondary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
            <i class="bi bi-people text-white fs-4"></i>
        </div>
        <h5 class="fw-bold mb-2">Aucun enfant lié.</h5>
        <p class="text-muted small mb-0">Contactez l'administration pour lier vos enfants.</p>
    </div>

@endif
@endsection