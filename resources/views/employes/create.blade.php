<!--ajout -->

@extends('layouts.employes')


@section('content')
<div class="container">
    <h2>Ajouter un employé ou une unité</h2>
    <form action="{{ route('employes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom du Gérant</label>
            <input type="text" name="nom_complet" class="form-control"  placeholder="obligatoire" required>
        </div>
        <div class="mb-3">
            <label>secteur</label>
            <input type="text" name="poste" class="form-control"  placeholder="obligatoire" required>
        </div>
        <div class="mb-3">
            <label>Unité de/du :</label>
            <input type="text" name="departement" class="form-control" placeholder="facultatif">
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control"  placeholder="obligatoire" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"  placeholder="facultatif">
        </div>
        <div class="mb-3">
            <label>Matricule</label>
            <input type="text" name="matricule" class="form-control"  placeholder="facultatif">
        </div>
        <div class="mb-3">
            <label>Date </label>
            <input type="date" name="date_embauche" class="form-control" >
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('employes.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
