@extends('layouts.all')

@section('title', 'Modifier fiche de suivi')

@section('content')
<h2>✏️ Modifier la fiche de suivi</h2>

<form method="POST" action="{{ route('fiche_suivi.update', [$materiel->id, $fiche->id]) }}" class="mt-3">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Désignation</label>
        <input type="text" name="designation" class="form-control" value="{{ $fiche->designation }}" required>
    </div>
    <div class="mb-3">
        <label>Quantité</label>
        <input type="number" name="quantite" class="form-control" value="{{ $fiche->quantite }}" required>
    </div>
    <div class="mb-3">
        <label>Rechange</label>
        <select name="rechange" class="form-control" required>
            <option value="Oui" @if($fiche->rechange === 'Oui') selected @endif>Oui</option>
            <option value="Non" @if($fiche->rechange === 'Non') selected @endif>Non</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Montant</label>
        <input type="number" name="montant" class="form-control" value="{{ $fiche->montant }}">
    </div>
    <div class="mb-3">
        <label>Technicien</label>
        <input type="text" name="technicien" class="form-control" value="{{ $fiche->technicien }}" required>
    </div>
    <div class="mb-3">
        <label>Date intervention</label>
        <input type="date" name="date_intervention" class="form-control" value="{{ $fiche->date_intervention }}" required>
    </div>
    <button type="submit" class="btn btn-success">💾 Mettre à jour</button>
    <a href="{{ route('fiche_suivi.index', $materiel->id) }}" class="btn btn-secondary">↩️ Retour</a>
</form>
@endsection
