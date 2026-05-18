{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-event"></i> Modifier le rendez-vous</h2>
    <a href="{{ route('rendez-vous.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en PUT vers rendez-vous.update --}}
        <form action="{{ route('rendez-vous.update', $rendezVous) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">

                {{-- Menu déroulant patients : sélectionne le patient actuel --}}
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                        <option value="">-- Choisir un patient --</option>
                        @foreach($patients as $patient)
                            {{-- Sélectionne automatiquement le patient du rendez-vous --}}
                            <option value="{{ $patient->id }}" {{ $rendezVous->patient_id == $patient->id ? 'selected' : '' }}>
                                {{ $patient->nom }} {{ $patient->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Menu déroulant médecins : sélectionne le médecin actuel --}}
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="medecin_id" class="form-select @error('medecin_id') is-invalid @enderror" required>
                        <option value="">-- Choisir un médecin --</option>
                        @foreach($medecins as $medecin)
                            {{-- Sélectionne automatiquement le médecin du rendez-vous --}}
                            <option value="{{ $medecin->id }}" {{ $rendezVous->medecin_id == $medecin->id ? 'selected' : '' }}>
                                Dr. {{ $medecin->nom }} {{ $medecin->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('medecin_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ date : pré-rempli avec Carbon au bon format --}}
                <div class="col-md-6">
                    <label class="form-label">Date et heure</label>
                    <input type="datetime-local" name="date_heure"
                        class="form-control @error('date_heure') is-invalid @enderror"
                        value="{{ old('date_heure', \Carbon\Carbon::parse($rendezVous->date_heure)->format('Y-m-d\TH:i')) }}" required>
                    @error('date_heure') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Menu statut : sélectionne le statut actuel --}}
                <div class="col-md-6">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select" required>
                        <option value="planifie" {{ $rendezVous->statut == 'planifie' ? 'selected' : '' }}>Planifié</option>
                        <option value="confirme" {{ $rendezVous->statut == 'confirme' ? 'selected' : '' }}>Confirmé</option>
                        <option value="annule"   {{ $rendezVous->statut == 'annule'   ? 'selected' : '' }}>Annulé</option>
                        <option value="termine"  {{ $rendezVous->statut == 'termine'  ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>

                {{-- Champ motif --}}
                <div class="col-12">
                    <label class="form-label">Motif</label>
                    <input type="text" name="motif" class="form-control @error('motif') is-invalid @enderror"
                        value="{{ old('motif', $rendezVous->motif) }}" required>
                    @error('motif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ notes --}}
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $rendezVous->notes) }}</textarea>
                </div>

                {{-- Bouton de soumission --}}
                <div class="col-12">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Modifier
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection