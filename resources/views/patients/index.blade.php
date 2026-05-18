{{-- Hérite du layout principal app.blade.php --}}
@extends('layouts.app')

{{-- Définit le contenu de la zone @yield('content') --}}
@section('content')

{{-- En-tête de la page avec titre et bouton d'ajout --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Liste des patients</h2>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouveau patient
    </a>
</div>

{{-- Tableau de la liste des patients --}}
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Date de naissance</th>
                    <th>Téléphone</th>
                    <th>Sexe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse : boucle sur les patients, affiche le message si vide --}}
                @forelse($patients as $patient)
                <tr>
                    <td>{{ $patient->id }}</td>
                    <td><strong>{{ $patient->nom }} {{ $patient->prenom }}</strong></td>

                    {{-- Carbon : formate la date en format français (dd/mm/yyyy) --}}
                    <td>{{ \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') }}</td>
                    <td>{{ $patient->telephone }}</td>

                    {{-- Badge coloré selon le sexe --}}
                    <td>
                        <span class="badge {{ $patient->sexe == 'M' ? 'bg-primary' : 'bg-danger' }}">
                            {{ $patient->sexe == 'M' ? 'Homme' : 'Femme' }}
                        </span>
                    </td>

                    {{-- Boutons d'action : voir, modifier, supprimer --}}
                    <td>
                        {{-- Bouton Voir --}}
                        <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i>
                        </a>

                        {{-- Bouton Modifier --}}
                        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Formulaire de suppression avec confirmation --}}
                        <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Supprimer ce patient ?')">
                            @csrf          {{-- Token de sécurité anti-CSRF --}}
                            @method('DELETE') {{-- Simule la méthode DELETE (HTML ne supporte que GET/POST) --}}
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                {{-- Affiché si la liste est vide --}}
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucun patient enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection