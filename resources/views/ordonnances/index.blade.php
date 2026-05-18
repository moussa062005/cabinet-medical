{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')

{{-- En-tête avec titre et bouton d'ajout --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-medical"></i> Liste des ordonnances</h2>
    <a href="{{ route('ordonnances.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouvelle ordonnance
    </a>
</div>

{{-- Tableau de la liste des ordonnances --}}
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Date</th>
                    <th>Médicaments</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- Boucle sur les ordonnances --}}
                @forelse($ordonnances as $ordonnance)
                <tr>
                    <td>{{ $ordonnance->id }}</td>

                    {{-- Accès au patient via la relation belongsTo --}}
                    <td><strong>{{ $ordonnance->patient->nom }} {{ $ordonnance->patient->prenom }}</strong></td>

                    {{-- Accès au médecin via la relation belongsTo --}}
                    <td>Dr. {{ $ordonnance->medecin->nom }} {{ $ordonnance->medecin->prenom }}</td>

                    {{-- Formatage de la date --}}
                    <td>{{ \Carbon\Carbon::parse($ordonnance->date_ordonnance)->format('d/m/Y') }}</td>

                    {{-- Str::limit : coupe à 50 caractères --}}
                    <td>{{ Str::limit($ordonnance->medicaments, 50) }}</td>

                    {{-- Boutons voir, modifier, supprimer --}}
                    <td>
                        <a href="{{ route('ordonnances.show', $ordonnance) }}" class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('ordonnances.edit', $ordonnance) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('ordonnances.destroy', $ordonnance) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Supprimer cette ordonnance ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                {{-- Message si aucune ordonnance --}}
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucune ordonnance enregistrée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection