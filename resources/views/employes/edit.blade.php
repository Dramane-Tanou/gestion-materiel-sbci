<!--modifier -->
@extends('layouts.employes')


@section('content')
<div class="container">
    <h2>✏️ Modifier un employé</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('employes.update', $employe->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom du gérant</label>
            <input type="text" name="nom_complet" class="form-control" value="{{ $employe->nom_complet }}" required>
        </div>

        <div class="mb-3">
            <label>secteur</label>
            <input type="text" name="poste" class="form-control" value="{{ $employe->poste }}">
        </div>

        <div class="mb-3">
            <label>Unité de/du :</label>
            <input type="text" name="departement" class="form-control" value="{{ $employe->departement }}">
        </div>

        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="{{ $employe->telephone }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $employe->email }}">
        </div>

        <div class="mb-3">
            <label>Matricule</label>
            <input type="text" name="matricule" class="form-control" value="{{ $employe->matricule }}">
        </div>

        <div class="mb-3">
            <label>Date </label>
            <input type="date" name="date_embauche" class="form-control" value="{{ $employe->date_embauche }}">
        </div>

        <button type="submit" class="btn btn-success">💾 Enregistrer les modifications</button>
        <a href="{{ route('employes.index') }}" class="btn btn-secondary">↩️ Annuler</a>
    </form>
</div>
@endsection
