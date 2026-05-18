@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil-square"></i> Modifier le dossier de {{ $patient->nom }} {{ $patient->prenom }}</h2>
    <a href="{{ route('dossiers.show', $patient) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('dossiers.update', $patient) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Antécédents</label>
                    <textarea name="antecedents" class="form-control" rows="4">{{ old('antecedents', $dossier->antecedents) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Allergies</label>
                    <textarea name="allergies" class="form-control" rows="4">{{ old('allergies', $dossier->allergies) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Maladies chroniques</label>
                    <textarea name="maladies_chroniques" class="form-control" rows="4">{{ old('maladies_chroniques', $dossier->maladies_chroniques) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="4">{{ old('notes', $dossier->notes) }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection