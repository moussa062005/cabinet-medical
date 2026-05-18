{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person"></i> {{ $patient->nom }} {{ $patient->prenom }}</h2>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">

    {{-- Colonne gauche : informations personnelles du patient --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-person-circle"></i> Informations
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> {{ $patient->nom }} {{ $patient->prenom }}</p>
                <p><strong>Naissance :</strong> {{ \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') }}</p>
                <p><strong>Sexe :</strong> {{ $patient->sexe == 'M' ? 'Homme' : 'Femme' }}</p>
                <p><strong>Téléphone :</strong> {{ $patient->telephone }}</p>
                {{-- ?? '-' : affiche '-' si la valeur est nulle --}}
                <p><strong>Email :</strong> {{ $patient->email ?? '-' }}</p>
                <p><strong>Adresse :</strong> {{ $patient->adresse ?? '-' }}</p>
                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            </div>
        </div>
    </div>

    {{-- Colonne droite : dossier médical, rendez-vous, ordonnances --}}
    <div class="col-md-8">

        {{-- Dossier médical du patient --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between">
                <span><i class="bi bi-folder2-open"></i> Dossier médical</span>
                <a href="{{ route('dossiers.edit', $patient) }}" class="btn btn-sm btn-light">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            </div>
            <div class="card-body">
                {{-- Vérifie si le dossier existe --}}
                @if($dossier)
                    <p><strong>Antécédents :</strong> {{ $dossier->antecedents ?? 'Aucun' }}</p>
                    <p><strong>Allergies :</strong> {{ $dossier->allergies ?? 'Aucune' }}</p>
                    <p><strong>Maladies chroniques :</strong> {{ $dossier->maladies_chroniques ?? 'Aucune' }}</p>
                    <p><strong>Notes :</strong> {{ $dossier->notes ?? '-' }}</p>
                @else
                    <p class="text-muted">Aucun dossier médical.</p>
                @endif
            </div>
        </div>

        {{-- Liste des rendez-vous du patient --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white d-flex justify-content-between">
                <span><i class="bi bi-calendar-check"></i> Rendez-vous</span>
                <a href="{{ route('rendez-vous.create') }}" class="btn btn-sm btn-light">
                    <i class="bi bi-plus"></i> Nouveau
                </a>
            </div>
            <div class="card-body">
                {{-- Boucle sur les rendez-vous --}}
                @forelse($rendezVous as $rv)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>{{ \Carbon\Carbon::parse($rv->date_heure)->format('d/m/Y H:i') }}</strong>
                        — {{ $rv->motif }}
                    </div>
                    {{-- Badge coloré selon le statut --}}
                    <span class="badge bg-{{ $rv->statut == 'confirme' ? 'success' : ($rv->statut == 'annule' ? 'danger' : 'warning') }}">
                        {{ ucfirst($rv->statut) }}
                    </span>
                </div>
                @empty
                <p class="text-muted">Aucun rendez-vous.</p>
                @endforelse
            </div>
        </div>

        {{-- Liste des ordonnances du patient --}}
        <div class="card shadow-sm">
            <div class="card-header bg-warning d-flex justify-content-between">
                <span><i class="bi bi-file-medical"></i> Ordonnances</span>
                <a href="{{ route('ordonnances.create') }}" class="btn btn-sm btn-light">
                    <i class="bi bi-plus"></i> Nouvelle
                </a>
            </div>
            <div class="card-body">
                @forelse($ordonnances as $ord)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>{{ \Carbon\Carbon::parse($ord->date_ordonnance)->format('d/m/Y') }}</strong>
                        {{-- Str::limit : coupe le texte à 50 caractères --}}
                        — {{ Str::limit($ord->medicaments, 50) }}
                    </div>
                    <a href="{{ route('ordonnances.show', $ord) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
                @empty
                <p class="text-muted">Aucune ordonnance.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection