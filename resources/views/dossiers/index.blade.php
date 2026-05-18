@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-folder2-open"></i> Dossiers medicaux</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Patient</th>
                    <th>Antécédents</th>
                    <th>Allergies</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dossiers as $dossier)
                <tr>
                    <td>{{ $dossier->id }}</td>
                    <td><strong>{{ $dossier->patient->nom }} {{ $dossier->patient->prenom }}</strong></td>
                    <td>{{ Str::limit($dossier->antecedents, 40) ?? '-' }}</td>
                    <td>{{ Str::limit($dossier->allergies, 40) ?? '-' }}</td>
                    <td>
                        <a href="{{ route('dossiers.show', $dossier->patient) }}" class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('dossiers.edit', $dossier->patient) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucun dossier medical.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection