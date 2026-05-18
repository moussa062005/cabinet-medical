{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-plus"></i> Nouveau médecin</h2>
    <a href="{{ route('medecins.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en POST vers medecins.store --}}
        <form action="{{ route('medecins.store') }}" method="POST">
            @csrf
            <div class="row g-3">

                {{-- Champ Nom --}}
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom') }}" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Prénom --}}
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                        value="{{ old('prenom') }}" required>
                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Email : doit être unique --}}
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Téléphone --}}
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
                        value="{{ old('telephone') }}" required>
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Spécialité : pré-rempli avec "Médecin généraliste" --}}
                <div class="col-md-6">
                    <label class="form-label">Spécialité</label>
                    <input type="text" name="specialite" class="form-control @error('specialite') is-invalid @enderror"
                        value="{{ old('specialite', 'Médecin généraliste') }}" required>
                    @error('specialite') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Horaires : optionnel --}}
                <div class="col-12">
                    <label class="form-label">Horaires</label>
                    <textarea name="horaires" class="form-control" rows="3"
                        placeholder="Ex: Lundi-Vendredi 8h-17h">{{ old('horaires') }}</textarea>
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