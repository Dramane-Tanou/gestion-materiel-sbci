@extends('layouts.all')

@section('title', 'Sélectionner un matériel')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">🖱️ Sélectionner un matériel pour ajouter une fiche de suivi</h2>

    <!-- Formulaire de recherche -->
    <form method="GET" action="" class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="🔎 Rechercher un matériel par nom ou numéro de série...">
    </form>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Numéro de série</th>
                <th>Quantité disponible</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="materielTable">
            @foreach($materiels as $materiel)
                <tr>
                    <td>{{ $materiel->nom }}</td>
                    <td>{{ $materiel->type }}</td>
                    <td>{{ $materiel->numero_serie }}</td>
                    <td>{{ $materiel->quantite }}</td>
                    <td>
                        <a href="{{ route('fiche_suivi.create', $materiel->id) }}" class="btn btn-primary btn-sm">
                            ➕ Ajouter une fiche
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- JS recherche instantanée -->
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#materielTable tr');

        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
@endsection
