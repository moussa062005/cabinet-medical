{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil-square"></i> Modifier le médecin</h2>
    <a href="{{ route('medecins.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en PUT vers medecins.update --}}
        <form action="{{ route('medecins.update', $medecin) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">

                {{-- Champ Nom : pré-rempli avec la valeur actuelle --}}
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom', $medecin->nom) }}" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Prénom --}}
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                        value="{{ old('prenom', $medecin->prenom) }}" required>
                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Email --}}
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $medecin->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Téléphone --}}
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
                        value="{{ old('telephone', $medecin->telephone) }}" required>
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Spécialité --}}
                <div class="col-md-6">
                    <label class="form-label">Spécialité</label>
                    <input type="text" name="specialite" class="form-control @error('specialite') is-invalid @enderror"
                        value="{{ old('specialite', $medecin->specialite) }}" required>
                    @error('specialite') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Horaires --}}
                <div class="col-12">
                    <label class="form-label">Horaires</label>
                    <textarea name="horaires" class="form-control" rows="3">{{ old('horaires', $medecin->horaires) }}</textarea>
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