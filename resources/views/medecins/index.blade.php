{{-- Hérite du layout principal --}}
@extends('layouts.app')

@section('content')

{{-- En-tête avec titre et bouton d'ajout --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge"></i> Liste des médecins</h2>
    <a href="{{ route('medecins.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouveau médecin
    </a>
</div>

{{-- Tableau de la liste des médecins --}}
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Spécialité</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- Boucle sur les médecins --}}
                @forelse($medecins as $medecin)
                <tr>
                    <td>{{ $medecin->id }}</td>
                    {{-- Dr. ajouté devant le nom --}}
                    <td><strong>Dr. {{ $medecin->nom }} {{ $medecin->prenom }}</strong></td>
                    <td>{{ $medecin->specialite }}</td>
                    <td>{{ $medecin->telephone }}</td>
                    <td>{{ $medecin->email }}</td>
                    <td>
                        {{-- Bouton Voir --}}
                        <a href="{{ route('medecins.show', $medecin) }}" class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i>
                        </a>
                        {{-- Bouton Modifier --}}
                        <a href="{{ route('medecins.edit', $medecin) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        {{-- Formulaire suppression avec confirmation --}}
                        <form action="{{ route('medecins.destroy', $medecin) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Supprimer ce médecin ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                {{-- Message si aucun médecin --}}
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucun médecin enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection