@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-folder2-open"></i> Dossier de {{ $patient->nom }} {{ $patient->prenom }}</h2>
    <div>
        <a href="{{ route('dossiers.edit', $patient) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        <a href="{{ route('dossiers.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <i class="bi bi-file-medical"></i> Informations medicales
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <h6 class="text-muted">Antécédents</h6>
                <p>{{ $dossier->antecedents ?? 'Aucun antécédent renseigné.' }}</p>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted">Allergies</h6>
                <p>{{ $dossier->allergies ?? 'Aucune allergie renseignée.' }}</p>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted">Maladies chroniques</h6>
                <p>{{ $dossier->maladies_chroniques ?? 'Aucune maladie chronique renseignée.' }}</p>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted">Notes</h6>
                <p>{{ $dossier->notes ?? 'Aucune note.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection