{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge"></i> Dr. {{ $medecin->nom }} {{ $medecin->prenom }}</h2>
    <a href="{{ route('medecins.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">

    {{-- Colonne gauche : informations du médecin --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-person-circle"></i> Informations
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> Dr. {{ $medecin->nom }} {{ $medecin->prenom }}</p>
                <p><strong>Spécialité :</strong> {{ $medecin->specialite }}</p>
                <p><strong>Téléphone :</strong> {{ $medecin->telephone }}</p>
                <p><strong>Email :</strong> {{ $medecin->email }}</p>
                {{-- ?? '-' : affiche '-' si horaires est vide --}}
                <p><strong>Horaires :</strong> {{ $medecin->horaires ?? '-' }}</p>
                <a href="{{ route('medecins.edit', $medecin) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            </div>
        </div>
    </div>

    {{-- Colonne droite : rendez-vous du médecin --}}
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between">
                <span><i class="bi bi-calendar-check"></i> Rendez-vous</span>
                <a href="{{ route('rendez-vous.create') }}" class="btn btn-sm btn-light">
                    <i class="bi bi-plus"></i> Nouveau
                </a>
            </div>
            <div class="card-body">
                {{-- Boucle sur les rendez-vous du médecin --}}
                @forelse($rendezVous as $rv)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>{{ \Carbon\Carbon::parse($rv->date_heure)->format('d/m/Y H:i') }}</strong>
                        {{-- Affiche le nom du patient lié au rendez-vous --}}
                        — {{ $rv->patient->nom }} {{ $rv->patient->prenom }}
                        <span class="text-muted">| {{ $rv->motif }}</span>
                    </div>
                    {{-- Badge coloré selon le statut du rendez-vous --}}
                    <span class="badge bg-{{ $rv->statut == 'confirme' ? 'success' : ($rv->statut == 'annule' ? 'danger' : 'warning') }}">
                        {{ ucfirst($rv->statut) }}
                    </span>
                </div>
                @empty
                <p class="text-muted">Aucun rendez-vous.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection