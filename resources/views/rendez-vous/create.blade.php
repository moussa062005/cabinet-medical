{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-plus"></i> Nouveau rendez-vous</h2>
    <a href="{{ route('rendez-vous.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en POST vers rendez-vous.store --}}
        <form action="{{ route('rendez-vous.store') }}" method="POST">
            @csrf
            <div class="row g-3">

                {{-- Menu déroulant des patients --}}
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                        <option value="">-- Choisir un patient --</option>
                        {{-- Boucle sur tous les patients pour remplir le menu --}}
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->nom }} {{ $patient->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Menu déroulant des médecins --}}
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="medecin_id" class="form-select @error('medecin_id') is-invalid @enderror" required>
                        <option value="">-- Choisir un médecin --</option>
                        {{-- Boucle sur tous les médecins pour remplir le menu --}}
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id }}" {{ old('medecin_id') == $medecin->id ? 'selected' : '' }}>
                                Dr. {{ $medecin->nom }} {{ $medecin->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('medecin_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ date et heure : type datetime-local --}}
                <div class="col-md-6">
                    <label class="form-label">Date et heure</label>
                    <input type="datetime-local" name="date_heure"
                        class="form-control @error('date_heure') is-invalid @enderror"
                        value="{{ old('date_heure') }}" required>
                    @error('date_heure') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Menu déroulant du statut --}}
                <div class="col-md-6">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                        <option value="planifie" {{ old('statut') == 'planifie' ? 'selected' : '' }}>Planifié</option>
                        <option value="confirme" {{ old('statut') == 'confirme' ? 'selected' : '' }}>Confirmé</option>
                        <option value="annule"   {{ old('statut') == 'annule'   ? 'selected' : '' }}>Annulé</option>
                        <option value="termine"  {{ old('statut') == 'termine'  ? 'selected' : '' }}>Terminé</option>
                    </select>
                    @error('statut') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ motif --}}
                <div class="col-12">
                    <label class="form-label">Motif</label>
                    <input type="text" name="motif" class="form-control @error('motif') is-invalid @enderror"
                        value="{{ old('motif') }}" required>
                    @error('motif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ notes : optionnel --}}
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                </div>

                {{-- Bouton de soumission --}}
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection