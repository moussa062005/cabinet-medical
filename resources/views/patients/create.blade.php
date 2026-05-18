{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-plus"></i> Nouveau patient</h2>
    {{-- Bouton retour vers la liste --}}
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en POST vers patients.store --}}
        <form action="{{ route('patients.store') }}" method="POST">
            @csrf {{-- Token de sécurité obligatoire pour tous les formulaires --}}
            <div class="row g-3">

                {{-- Champ Nom --}}
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    {{-- @error : affiche is-invalid si le champ a une erreur de validation --}}
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom') }}" required> {{-- old() : garde la valeur si le formulaire est resoumis --}}
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Prénom --}}
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                        value="{{ old('prenom') }}" required>
                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Date de naissance --}}
                <div class="col-md-6">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror"
                        value="{{ old('date_naissance') }}" required>
                    @error('date_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Sexe : menu déroulant --}}
                <div class="col-md-6">
                    <label class="form-label">Sexe</label>
                    <select name="sexe" class="form-select @error('sexe') is-invalid @enderror" required>
                        <option value="">-- Choisir --</option>
                        <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Homme</option>
                        <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Femme</option>
                    </select>
                    @error('sexe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Téléphone --}}
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
                        value="{{ old('telephone') }}" required>
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Email (optionnel) --}}
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Adresse (optionnel) --}}
                <div class="col-12">
                    <label class="form-label">Adresse</label>
                    <textarea name="adresse" class="form-control" rows="2">{{ old('adresse') }}</textarea>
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