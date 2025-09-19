@extends('layouts.materiel_ajout')

@section('content')
<div class="container">
    <h2>Ajouter un matériel</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('materiel_ajout.store') }}">
        @csrf

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom"  placeholder="obligatoire" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" class="form-control" id="type" name="type"  placeholder="obligatoire" required>
        </div>
      <div class="mb-3">
    <label for="numero_serie" class="form-label">Numéro de série</label>
    <input type="text" class="form-control" id="numero_serie" name="numero_serie"  placeholder="facultatif">
</div>


        <div class="mb-3">
            <label for="date_ajout" class="form-label">Date d’ajout</label>
            <input type="date" class="form-control" name="date_ajout" required>
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité</label>
            <input type="number" id="quantite" name="quantite" class="form-control" min="1" required>
        </div>

        {{-- Affichage de la quantité déjà existante (en cas d’ajout supplémentaire du même matériel) --}}
        <div class="mb-3">
            <small id="quantite_disponible_info" class="text-muted"></small>
        </div>

        <button type="submit" class="btn btn-success">💾 Enregistrer</button>
        <a href="{{ route('materiel_ajout.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const nomInput = document.getElementById('nom');
        const typeInput = document.getElementById('type');
        const infoText = document.getElementById('quantite_disponible_info');

        const fetchQuantite = () => {
            const nom = nomInput.value.trim();
            const type = typeInput.value.trim();

            if (nom && type) {
                fetch(`/materiel/quantite-disponible?nom=${encodeURIComponent(nom)}&type=${encodeURIComponent(type)}`)
                    .then(res => res.json())
                    .then(data => {
                        infoText.textContent = `🔍 Quantité déjà disponible pour ce matériel : ${data.quantite}`;
                    })
                    .catch(err => {
                        console.error(err);
                        infoText.textContent = "Erreur lors du chargement de la quantité.";
                    });
            } else {
                infoText.textContent = "";
            }
        };

        nomInput.addEventListener('input', fetchQuantite);
        typeInput.addEventListener('input', fetchQuantite);
    });
</script>
@endsection
