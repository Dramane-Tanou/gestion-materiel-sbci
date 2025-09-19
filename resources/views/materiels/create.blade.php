@extends('layouts.materiels')

@section('content')
<div class="container mt-4">
    <form method="POST" action="{{ route('materiels.store') }}">
        @csrf

        <!-- Nom du matériel -->
        <div class="form-group mb-3">
            <label for="nom">Nom du matériel *</label>
            <select name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" required>
                <option value="">-- Choisir un nom --</option>
                @foreach ($nomsMateriel as $nom)
                    <option value="{{ $nom }}" {{ old('nom') == $nom ? 'selected' : '' }}>{{ $nom }}</option>
                @endforeach
            </select>
            @error('nom')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Type du matériel -->
        <div class="form-group mb-3">
            <label for="type">Type du matériel *</label>
            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                <option value="">-- Choisir un type --</option>
                {{-- sera rempli par JS --}}
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Numéro de série -->
        <div class="form-group mb-3">
            <label for="numero_serie">Numéro de série *</label>
            <select name="numero_serie" id="numero_serie" class="form-control @error('numero_serie') is-invalid @enderror" required>
                <option value="">-- Choisir un numéro de série --</option>
                {{-- sera rempli par JS --}}
            </select>
            @error('numero_serie')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Employé (optionnel) -->
        <div class="form-group mb-3">
            <label for="employe_id">Affecté à (unité/employé)</label>
            <select name="employe_id" id="employe_id" class="form-control">
                <option value="">-- Aucun --</option>
                @foreach ($employes as $employe)
                    <option value="{{ $employe->id }}" {{ old('employe_id') == $employe->id ? 'selected' : '' }}>
                        {{ $employe->nom_complet ?? $employe->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Date d'affectation -->
        <div class="form-group mb-3">
            <label for="date_affectation">Date d’affectation</label>
            <input type="date" name="date_affectation" id="date_affectation" class="form-control" disabled value="{{ old('date_affectation') }}">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('materiels.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nomSelect = document.getElementById('nom');
    const typeSelect = document.getElementById('type');
    const numeroSerieSelect = document.getElementById('numero_serie');
    const employeSelect = document.getElementById('employe_id');
    const dateInput = document.getElementById('date_affectation');

    // Récupérer les materiels du backend (nom, type, numero_serie)
    const materiels = @json(App\Models\MaterielAjout::all(['nom', 'type', 'numero_serie']));

    function updateTypesForNom(selectedNom) {
        typeSelect.innerHTML = '<option value="">-- Choisir un type --</option>';
        if (!selectedNom) {
            updateNumeroSerie('', '');
            return;
        }

        const types = materiels
            .filter(m => m.nom === selectedNom)
            .map(m => m.type);

        const uniqueTypes = [...new Set(types)];

        uniqueTypes.forEach(type => {
            const option = document.createElement('option');
            option.value = type;
            option.textContent = type;
            typeSelect.appendChild(option);
        });

        // Restaure la valeur old('type') si existante
        @if(old('type'))
            typeSelect.value = "{{ old('type') }}";
        @endif

        updateNumeroSerie(selectedNom, typeSelect.value);
    }

    function updateNumeroSerie(selectedNom, selectedType) {
        numeroSerieSelect.innerHTML = '<option value="">-- Choisir un numéro de série --</option>';

        if (!selectedNom || !selectedType) return;

        const numeros = materiels
            .filter(m => m.nom === selectedNom && m.type === selectedType)
            .map(m => m.numero_serie);

        numeros.forEach(numero => {
            const option = document.createElement('option');
            option.value = numero;
            option.textContent = numero;
            numeroSerieSelect.appendChild(option);
        });

        // Restaure la valeur old('numero_serie') si existante
        @if(old('numero_serie'))
            numeroSerieSelect.value = "{{ old('numero_serie') }}";
        @endif
    }

    // Active/désactive date selon choix employé
    function toggleDateField() {
        if (employeSelect.value) {
            dateInput.removeAttribute('disabled');
        } else {
            dateInput.value = '';
            dateInput.setAttribute('disabled', 'disabled');
        }
    }

    // Événements
    nomSelect.addEventListener('change', () => {
        updateTypesForNom(nomSelect.value);
    });

    typeSelect.addEventListener('change', () => {
        updateNumeroSerie(nomSelect.value, typeSelect.value);
    });

    employeSelect.addEventListener('change', toggleDateField);

    // Initialisation au chargement (pour réafficher les anciennes valeurs)
    updateTypesForNom(nomSelect.value);
    toggleDateField();
});
</script>
@endsection
