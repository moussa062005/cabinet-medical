{{-- Hérite du layout principal --}}

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil-square"></i> Modifier l'ordonnance</h2>
    <a href="{{ route('ordonnances.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en PUT vers ordonnances.update --}}
        <form action="{{ route('ordonnances.update', $ordonnance) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">

                {{-- Menu déroulant patients : sélectionne le patient actuel --}}
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-select" required>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ $ordonnance->patient_id == $patient->id ? 'selected' : '' }}>
                                {{ $patient->nom }} {{ $patient->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Menu déroulant médecins : sélectionne le médecin actuel --}}
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="medecin_id" class="form-select" required>
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id }}" {{ $ordonnance->medecin_id == $medecin->id ? 'selected' : '' }}>
                                Dr. {{ $medecin->nom }} {{ $medecin->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Champ date : pré-rempli avec la date actuelle --}}
                <div class="col-md-6">
                    <label class="form-label">Date de l'ordonnance</label>
                    <input type="date" name="date_ordonnance" class="form-control"
                        value="{{ old('date_ordonnance', $ordonnance->date_ordonnance) }}" required>
                </div>

                {{-- Champ médicaments --}}
                <div class="col-12">
                    <label class="form-label">Médicaments</label>
                    <textarea name="medicaments" class="form-control" rows="4">{{ old('medicaments', $ordonnance->medicaments) }}</textarea>
                </div>

                {{-- Champ posologie --}}
                <div class="col-12">
                    <label class="form-label">Posologie</label>
                    <textarea name="posologie" class="form-control" rows="4">{{ old('posologie', $ordonnance->posologie) }}</textarea>
                </div>

                {{-- Champ instructions --}}
                <div class="col-12">
                    <label class="form-label">Instructions</label>
                    <textarea name="instructions" class="form-control" rows="3">{{ old('instructions', $ordonnance->instructions) }}</textarea>
                </div>

                {{-- Bouton de soumission --}}
                <div class="col-12">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Modifier
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection