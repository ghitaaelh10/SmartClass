@extends('layouts.app')

@section('title', 'Historique des absences')

@section('content')
<div class="card-modern mb-4 animate">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h4 class="fw-bold mb-1">Historique</h4>
            <p class="text-muted small mb-0">Demandes traitées</p>
        </div>
        <a href="{{ route('admin.absences.index') }}" class="btn btn-outline-modern btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="card-modern animate">
    @if($absences->count() > 0)
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Motif</th>
                        <th>Période</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($absences as $a)
                    <tr>
                        <td class="small fw-medium">{{ $a->student->name }}</td>
                        <td class="small">{{ ucfirst($a->type) }}</td>
                        <td class="small">{{ $a->start_date->format('d/m') }}</td>
                        <td>
                            @if($a->status === 'approved')
                                <span class="badge-modern badge-success">✓</span>
                            @else
                                <span class="badge-modern badge-danger">✗</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $absences->links() }}</div>
    @else
        <p class="text-muted text-center py-4 small">Aucun historique.</p>
    @endif
</div>
@endsection