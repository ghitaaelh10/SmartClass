@extends('layouts.app')
@section('title', 'Mon Espace')
@section('content')

    <div class="row g-3 mb-4">
        <!-- Carte d'absence -->
        <div class="col-md-4 animate">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="bi bi-calendar-x"></i></div>
                <div class="stat-value">{{ $user->absence_rate ?? 0 }}%</div>
                <div class="stat-label">Taux d'absence</div>
                <a href="{{ route('absences.index') }}" class="btn btn-outline-modern btn-sm mt-2">
                    Voir mes absences
                </a>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('absences.request') }}" class="btn btn-primary-modern btn-sm">
            <i class="bi bi-plus"></i> Demander une absence
        </a>
    </div>

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            @if($user->photo_path)
                <img src="{{ asset('storage/'.$user->photo_path) }}" class="rounded-circle" width="72" height="72" style="object-fit:cover">
            @else
                <span class="avatar avatar-green" style="width:72px;height:72px;font-size:1.5rem">{{ substr($user->name,0,1) }}</span>
            @endif
            <div>
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="text-muted small mb-0">Étudiant 🎓</p>
                @if($user->parent)<small class="text-muted">Parent: {{ $user->parent->name }}</small>@endif
            </div>
            <span class="badge-modern badge-student ms-auto">Étudiant</span>
        </div>
    </div>

    <h5 class="fw-bold mb-3 animate">📚 Mes Cours ({{ $courses->count() }})</h5>
    
    @if($courses->count() > 0)
        <div class="table-responsive animate animate-delay-1">
            <table class="table table-modern">
                <thead>
                    <tr><th>Cours</th><th>Professeur</th><th>Description</th><th>Note</th><th>Commentaire</th></tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                        @php $grade = $course->grades()->where('student_id', $user->id)->first(); @endphp
                        <tr>
                            <td class="fw-medium">{{ $course->name }}</td>
                            <td class="small">{{ $course->teacher->name }}</td>
                            <td class="small text-muted">{{ Str::limit($course->description, 40) }}</td>
                            <td>
                                @if($grade)
                                    <span class="badge-modern badge-success">{{ $grade->score }}/20</span>
                                @else
                                    <span class="badge-modern badge-secondary">En attente</span>
                                @endif
                            </td>
                            <td class="small">{{ $grade ? $grade->comment : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
    <div class="card-modern text-center py-5 animate">
        <i class="bi bi-book text-muted fs-1"></i>
        <p class="text-muted mt-3 mb-0 small">Aucun cours inscrit.</p>
    </div>

@endif
@endsection