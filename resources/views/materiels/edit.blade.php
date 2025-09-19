@extends('layouts.materiels')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">✏️ Modifier le matériel</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('materiels.update', $materiel->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom du matériel</label>
                    <select class="form-select" id="nom" name="nom" required>
                        <option value="">-- Choisir un nom --</option>
                        @foreach($nomsMateriel as $nom)
                            <option value="{{ $nom }}" {{ old('nom', $materiel->nom) == $nom ? 'selected' : '' }}>{{ $nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="">-- Choisir un type --</option>
                        @foreach($typesMateriel as $type)
                            <option value="{{ $type }}" {{ old('type', $materiel->type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="employe_id" class="form-label">Affecté à</label>
                    <select name="employe_id" id="employe_id" class="form-select">
                        <option value="">-- Aucun --</option>
                        @foreach($employes as $employe)
                            <option value="{{ $employe->id }}" {{ old('employe_id', $materiel->employe_id) == $employe->id ? 'selected' : '' }}>
                                {{ $employe->nom_complet }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date_affectation" class="form-label">Date d’affectation</label>
                    <input type="date" name="date_affectation" id="date_affectation" class="form-control"
                           value="{{ old('date_affectation', $materiel->date_affectation ? \Carbon\Carbon::parse($materiel->date_affectation)->format('Y-m-d') : '') }}">
                </div>

                <button type="submit" class="btn btn-success">💾 Enregistrer les modifications</button>
                <a href="{{ route('materiels.index') }}" class="btn btn-secondary">↩️ Retour</a>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const employeSelect = document.querySelector('#employe_id');
        const dateInput = document.querySelector('#date_affectation');

        function toggleDateField() {
            if (employeSelect.value) {
                dateInput.removeAttribute('disabled');
            } else {
                dateInput.value = '';
                dateInput.setAttribute('disabled', 'disabled');
            }
        }

        toggleDateField();
        employeSelect.addEventListener('change', toggleDateField);
    });
</script>
@endsection
