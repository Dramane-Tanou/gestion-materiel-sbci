@extends('layouts.all')

@section('title', 'Fiches de suivi')

@section('content')
<h2>📋 Fiches de suivi du matériel : {{ $materiel->nom }} ({{ $materiel->numero_serie }})</h2>

<a href="{{ route('fiche_suivi.create', $materiel->id) }}" class="btn btn-primary my-3">➕ Ajouter une fiche</a>

<table class="table table-bordered text-center">
    <thead class="table-primary">
        <tr>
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
                <td>
                    <a href="{{ route('fiche_suivi.edit', [$materiel->id, $fiche->id]) }}" class="btn btn-warning btn-sm">✏️ Modifier</a>
                    <form action="{{ route('fiche_suivi.destroy', [$materiel->id, $fiche->id]) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette fiche ?')">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-muted">Aucune fiche enregistrée pour ce matériel.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
