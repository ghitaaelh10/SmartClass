@extends('layouts.app')
@section('title', 'Espace Enseignant')
@section('content')

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">Espace Enseignants 👨‍🏫 </h4>
                <p class="text-muted small mb-0">{{ $user->name }}</p>
            </div>
            <div class="d-flex gap-2">
                <span class="badge-modern badge-teacher">Enseignant</span>
                @if($user->cv_path)
                    <a href="{{ asset('storage/'.$user->cv_path) }}" class="btn btn-sm btn-outline-modern" target="_blank">
                        <i class="bi bi-file-earmark-pdf"></i> CV
                    </a>
                @endif
            </div>
        </div>
    </div>


    <div class="card-modern mb-4 animate">
        <h5 class="card-title mb-3">Télécharger CV 📄</h5>
        <form action="{{ route('teacher.upload-cv') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap">
            @csrf
            <input type="file" name="cv" class="form-control" style="max-width:300px" accept=".pdf" required>
            <button type="submit" class="btn btn-primary-modern btn-sm"><i class="bi bi-cloud-upload"></i> Uploader</button>
        </form>
    </div>

    <h5 class="fw-bold mb-3 animate">📚 Mes Cours ({{ $courses->count() }})</h5>

    <div class="row g-3">
        @forelse($courses as $course)
        <div class="col-md-6 col-lg-4 animate">
            <div class="card-modern h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="fw-bold mb-0">{{ $course->name }}</h6>
                    <span class="badge-modern badge-secondary">{{ $course->students->count() }} élèves</span>
                </div>
                <p class="text-muted small mb-3">{{ Str::limit($course->description, 80) }}</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('teacher.grades', $course->id) }}" class="btn btn-primary-modern btn-sm">
                        <i class="bi bi-graph-up"></i> Gérer les notes
                    </a>
                    <button class="btn btn-outline-modern btn-sm" data-bs-toggle="modal" data-bs-target="#studentsModal{{ $course->id }}">
                        <i class="bi bi-people"></i> Voir étudiants
                    </button>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="studentsModal{{ $course->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">🎓 {{ $course->name }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="list-unstyled mb-0">
                            @foreach($course->students as $s)
                                <li class="py-2 border-bottom"><i class="bi bi-person me-2"></i>{{ $s->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-modern text-center py-5">
                <i class="bi bi-book text-muted fs-1"></i>
                <p class="text-muted mt-3 mb-0 small">Aucun cours assigné.</p>
            </div>
        </div>
        @endforelse
    </div>
@endsection