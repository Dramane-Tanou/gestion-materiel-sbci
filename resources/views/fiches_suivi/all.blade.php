@extends('layouts.all')

@section('title', '📋 Fiches de suivi')

@section('content')
<div class="container">
    <h2 class="mb-4">📋 Liste des fiches de suivi</h2>

    <!-- 🔍 Filtres -->
    <form method="GET" action="{{ route('fiches_suivi.all') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="technicien" class="form-label">Filtrer par technicien</label>
            <select name="technicien" id="technicien" class="form-select">
                <option value="">-- Tous les techniciens --</option>
                @foreach($techniciens as $tech)
                    <option value="{{ $tech }}" {{ request('technicien') == $tech ? 'selected' : '' }}>
                        {{ $tech }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label for="date_intervention" class="form-label">Filtrer par date</label>
            <input type="date" name="date_intervention" id="date_intervention" 
                   value="{{ request('date_intervention') }}" class="form-control">
        </div>

        <div class="col-md-4 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">🔍 Appliquer</button>
            <a href="{{ route('fiches_suivi.all') }}" class="btn btn-secondary">❌ Réinitialiser</a>
        </div>
    </form>

       
<div class="d-flex justify-content-between align-items-center mb-3">
   
    <a href="{{ route('fiche_suivi.selectMateriel') }}" class="btn btn-primary">
        ➕ Ajouter une fiche
    </a>
</div>



    <!-- 📑 Tableau des fiches -->
   <table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>Matériel</th>
            <th>Désignation (panne)</th>
            <th>Quantité</th>
            <th>Rechange</th>
            <th>Montant</th>
            <th>Technicien</th>
            <th>Date intervention</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($fiches as $fiche)
        <tr>
            <td>{{ $fiche->materiel->nom }} ({{ $fiche->materiel->numero_serie }})</td>
            <td>{{ $fiche->designation }}</td>
            <td>{{ $fiche->quantite }}</td>
            <td>
                <span class="badge {{ $fiche->rechange === 'Oui' ? 'bg-success' : 'bg-danger' }}">
                    {{ $fiche->rechange }}
                </span>
            </td>
            <td>{{ number_format($fiche->montant, 0, ',', ' ') }} F CFA</td>
            <td>{{ $fiche->technicien }}</td>
            <td>{{ \Carbon\Carbon::parse($fiche->date_intervention)->format('d/m/Y') }}</td>
            <td class="d-flex gap-2 justify-content-center">
                <!-- Modifier -->
                <a href="{{ route('fiche_suivi.edit', [$fiche->materiel_id, $fiche->id]) }}" 
                   class="btn btn-warning btn-sm">✏️ Modifier</a>

                <!-- Supprimer -->
                <form action="{{ route('fiche_suivi.destroy', [$fiche->materiel_id, $fiche->id]) }}" 
                      method="POST" onsubmit="return confirm('Supprimer cette fiche ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-muted">Aucune fiche enregistrée.</td></tr>
    @endforelse
    </tbody>
</table>

</div>
@endsection
