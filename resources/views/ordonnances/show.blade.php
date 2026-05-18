{{-- Hérite du layout principal --}}

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-medical"></i> Ordonnance #{{ $ordonnance->id }}</h2>
    <div>
        <a href="{{ route('ordonnances.edit', $ordonnance) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        <a href="{{ route('ordonnances.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

{{-- Carte des détails de l'ordonnance --}}
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-file-text"></i> Détails de l'ordonnance
    </div>
    <div class="card-body">
        <div class="row g-3">

            {{-- Nom du patient --}}
            <div class="col-md-6">
                <h6 class="text-muted">Patient</h6>
                <p><strong>{{ $ordonnance->patient->nom }} {{ $ordonnance->patient->prenom }}</strong></p>
            </div>

            {{-- Nom du médecin --}}
            <div class="col-md-6">
                <h6 class="text-muted">Médecin</h6>
                <p><strong>Dr. {{ $ordonnance->medecin->nom }} {{ $ordonnance->medecin->prenom }}</strong></p>
            </div>

            {{-- Date de l'ordonnance --}}
            <div class="col-md-6">
                <h6 class="text-muted">Date</h6>
                <p>{{ \Carbon\Carbon::parse($ordonnance->date_ordonnance)->format('d/m/Y') }}</p>
            </div>

            {{-- Liste des médicaments dans une boîte --}}
            <div class="col-12">
                <h6 class="text-muted">Médicaments</h6>
                <p class="border p-3 rounded bg-light">{{ $ordonnance->medicaments }}</p>
            </div>

            {{-- Posologie dans une boîte --}}
            <div class="col-12">
                <h6 class="text-muted">Posologie</h6>
                <p class="border p-3 rounded bg-light">{{ $ordonnance->posologie }}</p>
            </div>

            {{-- Instructions optionnelles --}}
            <div class="col-12">
                <h6 class="text-muted">Instructions</h6>
                <p>{{ $ordonnance->instructions ?? 'Aucune instruction.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection