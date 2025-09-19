@extends('layouts.materiel_ajout')

@section('content')
<div class="container">
    <h2>Modifier le matériel</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('materiel_ajout.update', $materiel->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" name="nom" value="{{ $materiel->nom }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" class="form-control" name="type" value="{{ $materiel->type }}" required>
        </div>

        <div class="mb-3">
            <label for="numero_serie" class="form-label">Numéro de série</label>
            <input type="text" class="form-control" name="numero_serie" value="{{ $materiel->numero_serie }}" required>
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité</label>
            <input type="number" class="form-control" name="quantite" value="{{ $materiel->quantite }}" required min="1">
        </div>

        <div class="mb-3">
            <label for="date_ajout" class="form-label">Date d’ajout</label>
            <input type="date" class="form-control" name="date_ajout" value="{{ $materiel->date_ajout }}" required>
        </div>

        <button type="submit" class="btn btn-success">✅ Mettre à jour</button>
        <a href="{{ route('materiel_ajout.index') }}" class="btn btn-secondary">↩️ Annuler</a>
    </form>
</div>
@endsection
