{{-- Hérite du layout principal --}}

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-plus"></i> Nouvelle ordonnance</h2>
    <a href="{{ route('ordonnances.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Formulaire envoyé en POST vers ordonnances.store --}}
        <form action="{{ route('ordonnances.store') }}" method="POST">
            @csrf
            <div class="row g-3">

                {{-- Menu déroulant des patients --}}
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                        <option value="">-- Choisir un patient --</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->nom }} {{ $patient->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Menu déroulant des médecins --}}
                <div class="col-md-6">
                    <label class="form-label">Médecin</label>
                    <select name="medecin_id" class="form-select @error('medecin_id') is-invalid @enderror" required>
                        <option value="">-- Choisir un médecin --</option>
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id }}" {{ old('medecin_id') == $medecin->id ? 'selected' : '' }}>
                                Dr. {{ $medecin->nom }} {{ $medecin->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('medecin_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ date : pré-rempli avec la date du jour --}}
                <div class="col-md-6">
                    <label class="form-label">Date de l'ordonnance</label>
                    <input type="date" name="date_ordonnance"
                        class="form-control @error('date_ordonnance') is-invalid @enderror"
                        value="{{ old('date_ordonnance', date('Y-m-d')) }}" required>
                    @error('date_ordonnance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ médicaments --}}
                <div class="col-12">
                    <label class="form-label">Médicaments</label>
                    <textarea name="medicaments" class="form-control @error('medicaments') is-invalid @enderror"
                        rows="4" placeholder="Ex: Paracétamol 1000mg, Amoxicilline 500mg">{{ old('medicaments') }}</textarea>
                    @error('medicaments') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ posologie --}}
                <div class="col-12">
                    <label class="form-label">Posologie</label>
                    <textarea name="posologie" class="form-control @error('posologie') is-invalid @enderror"
                        rows="4" placeholder="Ex: 1 comprimé matin et soir pendant 7 jours">{{ old('posologie') }}</textarea>
                    @error('posologie') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Champ instructions : optionnel --}}
                <div class="col-12">
                    <label class="form-label">Instructions</label>
                    <textarea name="instructions" class="form-control" rows="3">{{ old('instructions') }}</textarea>
                </div>

                {{-- Bouton de soumission --}}
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection