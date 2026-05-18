{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')

{{-- En-tête avec titre et bouton d'ajout --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calendar-check"></i> Liste des rendez-vous</h2>
    <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouveau rendez-vous
    </a>
</div>

{{-- Tableau de la liste des rendez-vous --}}
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Date & Heure</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- Boucle sur les rendez-vous --}}
                @forelse($rendezVous as $rv)
                <tr>
                    <td>{{ $rv->id }}</td>

                    {{-- Accès au patient via la relation belongsTo --}}
                    <td><strong>{{ $rv->patient->nom }} {{ $rv->patient->prenom }}</strong></td>

                    {{-- Accès au médecin via la relation belongsTo --}}
                    <td>Dr. {{ $rv->medecin->nom }} {{ $rv->medecin->prenom }}</td>

                    {{-- Formatage de la date avec Carbon --}}
                    <td>{{ \Carbon\Carbon::parse($rv->date_heure)->format('d/m/Y H:i') }}</td>
                    <td>{{ $rv->motif }}</td>

                    {{-- Badge coloré selon le statut --}}
                    <td>
                        <span class="badge bg-{{
                            $rv->statut == 'confirme' ? 'success' :
                            ($rv->statut == 'annule' ? 'danger' :
                            ($rv->statut == 'termine' ? 'secondary' : 'warning')) }}">
                            {{ ucfirst($rv->statut) }}
                        </span>
                    </td>

                    {{-- Boutons modifier et supprimer --}}
                    <td>
                        <a href="{{ route('rendez-vous.edit', $rv) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('rendez-vous.destroy', $rv) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Supprimer ce rendez-vous ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                {{-- Message si aucun rendez-vous --}}
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Aucun rendez-vous enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection