@extends('layouts.app')
@section('title', 'Gérer les Notes')
@section('content')

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1">Gérer les Notes 📊</h4>
                <p class="text-muted small mb-0">Cours: <strong>{{ $course->name }}</strong></p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-modern btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="card-modern mb-4 animate">
        <h5 class="card-title mb-3">Nouvelle note</h5>
        <form action="{{ route('teacher.add-grade') }}" method="POST">
            @csrf
            <input type="hidden" name="course_id" value="{{ $course->id }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Étudiant</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($course->students as $s)
                            @php $eg = $s->grades()->where('course_id', $course->id)->first(); @endphp
                            <option value="{{ $s->id }}" {{ $eg ? 'disabled' : '' }}>{{ $s->name }} {{ $eg ? '(Déjà noté)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Note (/20)</label>
                    <input type="number" name="score" class="form-control" min="0" max="20" step="0.25" placeholder="15.5" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Commentaire</label>
                    <input type="text" name="comment" class="form-control" placeholder="Ex: Très bon travail">
                </div>
            </div>
            <button type="submit" class="btn btn-primary-modern mt-3"><i class="bi bi-check-circle"></i> Enregistrer</button>
        </form>
    </div>

    <div class="card-modern animate">
        <h5 class="card-title mb-3">Notes enregistrées 📋</h5>
        @if($course->students->count() > 0)
        <div class="table-responsive">
            <table class="table table-modern table-sm mb-0">
                <thead>
                    <tr><th>Étudiant</th><th>Email</th><th>Note</th><th>Commentaire</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($course->students as $s)
                        @php $g = $s->grades()->where('course_id', $course->id)->first(); @endphp
                        <tr>
                            <td class="small fw-medium">
                                @if($s->photo_path)
                                    <img src="{{ asset('storage/'.$s->photo_path) }}" class="rounded-circle me-2" width="28" height="28" style="object-fit:cover">
                                @else
                                    <span class="avatar avatar-blue me-2" style="width:28px;height:28px;font-size:0.75rem">{{ substr($s->name,0,1) }}</span>
                                @endif
                                {{ Str::limit($s->name, 18) }}
                            </td>
                            <td class="small">{{ Str::limit($s->email, 20) }}</td>
                            <td>
                                @if($g)
                                    <span class="badge-modern badge-{{ $g->score >= 10 ? 'success' : 'danger' }}">{{ $g->score }}/20</span>
                                @else
                                    <span class="badge-modern badge-secondary">-</span>
                                @endif
                            </td>
                            <td class="small">{{ $g ? $g->comment : '-' }}</td>
                            <td>
                                @if($g)
                                    <button class="btn btn-sm btn-outline-modern" data-bs-toggle="modal" data-bs-target="#editModal{{ $s->id }}"><i class="bi bi-pencil"></i></button>
                                    <!-- Modal edit -->
                                    <div class="modal fade" id="editModal{{ $s->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('teacher.add-grade') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                    <input type="hidden" name="student_id" value="{{ $s->id }}">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title">✏️ Modifier</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3"><label class="form-label small">Étudiant</label><input type="text" class="form-control form-control-sm" value="{{ $s->name }}" disabled></div>
                                                        <div class="mb-3"><label class="form-label small">Note</label><input type="number" name="score" class="form-control form-control-sm" min="0" max="20" step="0.25" value="{{ $g->score }}" required></div>
                                                        <div class="mb-3"><label class="form-label small">Commentaire</label><input type="text" name="comment" class="form-control form-control-sm" value="{{ $g->comment }}"></div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-modern btn-sm" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary-modern btn-sm">Modifier</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <form action="{{ route('teacher.add-grade') }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                                        <input type="hidden" name="student_id" value="{{ $s->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-modern text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                @else
                                    <small class="text-muted">Non noté</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted small text-center py-3"><i class="bi bi-inbox me-1"></i>Aucun étudiant inscrit.</p>
        @endif
    </div>

@endsection