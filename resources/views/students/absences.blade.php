@extends('layouts.app')

@section('title', 'Mes absences')

@section('content')
<div class="row g-4">
    <!-- Carte statistiques -->
    <div class="col-md-4">
        <div class="card-modern animate">
            <h6 class="fw-bold mb-3">Statistiques</h6>
            <div class="text-center">
                <div style="width:100px;height:100px;border-radius:50%;background:var(--secondary);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                    <span class="text-white fw-bold" style="font-size:1.5rem">{{ $user->absence_rate ?? 0 }}%</span>
                </div>
                <p class="text-muted small mb-1">Taux d'absence</p>
                <p class="small">
                    <span class="badge-modern badge-success">{{ auth()->user()->approvedAbsences->count() ?? 0 }}</span> validées
                </p>
                <a href="{{ route('absences.request') }}" class="btn btn-primary-modern btn-sm mt-2">
                    <i class="bi bi-plus"></i> Nouvelle demande
                </a>
            </div>
        </div>
    </div>

    <!-- Liste des demandes -->
    <div class="col-md-8">
        <div class="card-modern animate animate-delay-1">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">Historique des demandes📋</h6>
                <span class="badge-modern badge-secondary">{{ $absences->total() }}</span>
            </div>
            
            @if($absences->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($absences as $absence)
                    <div class="list-group-item border-0 px-0 py-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="fw-medium">{{ ucfirst($absence->type) }}</span>
                                @if($absence->course)
                                    <small class="text-muted">• {{ $absence->course->name }}</small>
                                @endif
                            </div>
                            
                            @if($absence->status === 'approved')
                                <span class="badge-modern badge-success">Validée</span>
                            @elseif($absence->status === 'rejected')
                                <span class="badge-modern badge-danger">Refusée</span>
                            @else
                                <span class="badge-modern badge-warning">En attente ⏳</span>
                            @endif
                        </div>
                        
                        <p class="small mb-2">
                            <i class="bi bi-calendar me-1"></i>
                            {{ $absence->start_date->format('d/m/Y') }}
                            @if($absence->end_date)
                                → {{ $absence->end_date->format('d/m/Y') }}
                            @endif
                        </p>
                        
                        <p class="small text-muted mb-2">{{ Str::limit($absence->reason, 100) }}</p>
                        
                        @if($absence->justificatif_path)
                            <a href="{{ asset('storage/'.$absence->justificatif_path) }}" target="_blank" class="small text-decoration-none">
                                <i class="bi bi-paperclip me-1"></i>Voir le justificatif
                            </a>
                        @endif
                    </div>
                    @if(!$loop->last)<hr class="my-0">@endif
                    @endforeach
                </div>
                <div class="mt-3">{{ $absences->links() }}</div>
            @else
                <p class="text-muted text-center py-4 small">
                    <i class="bi bi-inbox me-2"></i>Aucune demande d'absence.
                    <a href="{{ route('absences.request') }}" class="text-decoration-none">En faire une</a>
                </p>
            @endif
        </div>
    </div>
</div>
@endsection