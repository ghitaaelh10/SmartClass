@extends('layouts.app')
@section('title', 'Demandes d\'absence')
@section('content')

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1">Demandes d'absence 📋</h4>
                <p class="text-muted small mb-0">En attente de validation</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.absences.history') }}" class="btn btn-outline-modern btn-sm">
                    <i class="bi bi-clock-history"></i> Historique
                </a>
                <span class="badge-modern badge-warning">{{ $absences->total() }} en attente</span>
            </div>
        </div>
    </div>

    @if($absences->count() > 0)
    <div class="row g-3">
        @foreach($absences as $absence)
        <div class="col-lg-6 animate">
            <div class="card-modern h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        @if($absence->student->photo_path)
                            <img src="{{ asset('storage/'.$absence->student->photo_path) }}" class="rounded-circle" width="48" height="48" style="object-fit:cover">
                        @else
                            <span class="avatar avatar-blue">{{ substr($absence->student->name,0,1) }}</span>
                        @endif
                        <div>
                            <h6 class="fw-bold mb-0">{{ $absence->student->name }}</h6>
                            <small class="text-muted">{{ $absence->student->email }}</small>
                        </div>
                    </div>
                    <span class="badge-modern badge-warning">En attente..</span>
                </div>

                <div class="mb-3">
                    <span class="badge-modern badge-secondary">{{ $absence->type }}</span>
                    @if($absence->course)
                        <span class="badge-modern badge-secondary ms-1">{{ $absence->course->name }}</span>
                    @endif
                </div>

                <p class="small mb-3">
                    <i class="bi bi-calendar me-1"></i>
                    {{ $absence->start_date->format('d/m/Y') }}
                    @if($absence->end_date)
                        → {{ $absence->end_date->format('d/m/Y') }}
                        <span class="text-muted">({{ $absence->duration }}j)</span>
                    @endif
                </p>

                <p class="small text-muted mb-3">{{ $absence->reason }}</p>

                @if($absence->justificatif_path)
                    <a href="{{ asset('storage/'.$absence->justificatif_path) }}" target="_blank" class="small text-decoration-none mb-3 d-block">
                        <i class="bi bi-paperclip me-1"></i>Voir le justificatif
                    </a>
                @endif

                <form action="{{ route('admin.absences.review', $absence->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">Votre commentaire</label>
                        <textarea name="admin_comment" class="form-control form-control-sm" rows="2" placeholder="Raison de la décision..."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="approved" class="btn btn-sm" style="background:#22c55e;color:white;border:none;padding:0.5rem 1rem;border-radius:10px">
                            <i class="bi bi-check"></i> Valider
                        </button>
                        <button type="submit" name="status" value="rejected" class="btn btn-sm" style="background:#ef4444;color:white;border:none;padding:0.5rem 1rem;border-radius:10px">
                            <i class="bi bi-x"></i> Refuser
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $absences->links() }}</div>
    @else
    <div class="card-modern text-center py-5 animate">
        <i class="bi bi-check-circle text-success fs-1"></i>
        <p class="text-muted mt-3 mb-0">Aucune demande en attente.</p>
    </div>
    
@endif
@endsection