{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil-square"></i> Modifier le patient</h2>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en PUT vers patients.update --}}
        <form action="{{ route('patients.update', $patient) }}" method="POST">
            @csrf
            @method('PUT') {{-- Simule la méthode PUT car HTML ne supporte que GET/POST --}}
            <div class="row g-3">

                {{-- Champ Nom : pré-rempli avec old() ou la valeur actuelle du patient --}}
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom', $patient->nom) }}" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Prénom --}}
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                        value="{{ old('prenom', $patient->prenom) }}" required>
                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ Date de naissance --}}
                <div class="col-md-6">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control"
                        value="{{ old('date_naissance', $patient->date_naissance) }}" required>
                </div>

                {{-- Champ Sexe : option sélectionnée selon la valeur actuelle --}}
                <div class="col-md-6">
                    <label class="form-label">Sexe</label>
                    <select name="sexe" class="form-select" required>
                        <option value="M" {{ $patient->sexe == 'M' ? 'selected' : '' }}>Homme</option>
                        <option value="F" {{ $patient->sexe == 'F' ? 'selected' : '' }}>Femme</option>
                    </select>
                </div>

                {{-- Champ Téléphone --}}
                <div class="col-md-6">
                    <label class="f