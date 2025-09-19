@extends('layouts.all')

@section('title', 'Nouvelle fiche de suivi')

@section('content')
<h2>➕ Nouvelle fiche de suivi pour {{ $materiel->nom }} ({{ $materiel->numero_serie }})</h2>

<form method="POST" action="{{ route('fiche_suivi.store', $materiel->id) }}" class="mt-3">
    @csrf
    <div class="mb-3">
        <label>Désignation</label>
        <input type="text" name="designation" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Quantité</label>
        <input type="number" name="quantite" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rechange</label>
        <select name="rechange" class="form-control" required>
            <option value="Oui">Oui</option>
            <option value="Non">Non</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Montant</label>
        <input type="number" name="montant" class="form-control">
    </div>
    <div class="mb-3">
        <label>Technicien</label>
        <input type="text" name="technicien" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Date intervention</label>
        <input type="date" name="date_intervention" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">✅ Enregistrer</button>
    <a href="{{ route('fiche_suivi.index', $materiel->id) }}" class="btn btn-secondary">↩️ Retour</a>
</form>
@endsection
