@extends('layouts.materiel_ajout')

@section('content')

{{-- 🎨 Style local --}}
<style>
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(to bottom right, #f3f7fa, #ffffff);
        color: #333;
    }

    .section-title {
        font-weight: 700;
        font-size: 1.8rem;
    }

    .btn-custom {
        min-width: 140px;
        font-weight: 500;
    }

    .card-table {
        background-color: #fff;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        border-radius: 8px;
    }

    .table th, .table td {
        vertical-align: middle;
        font-size: 0.95rem;
    }

    .fade-in {
        animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .d-print-block {
            display: block !important;
        }
    }
</style>

{{-- 🧾 Contenu --}}
<div class="container py-4 fade-in">
    {{-- Titre avec boutons --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h2 class="section-title">📦 Liste des matériels ajoutés</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('materiel_ajout.create') }}" class="btn btn-outline-primary btn-custom">➕ Ajouter</a>
            <button onclick="window.print()" class="btn btn-outline-success btn-custom">🖨️ Imprimer</button>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success no-print">{{ session('success') }}</div>
    @endif

    {{-- Titre visible uniquement à l'impression --}}
    <h2 class="d-none d-print-block mb-3 text-center fw-bold">📦 Liste des matériels ajoutés</h2>

    {{-- Table dans une carte --}}
    <div class="card card-table p-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Numéro de série</th>
                        <th>Quantité</th> {{-- 🆕 Colonne ajoutée --}}
                        <th>Date d’ajout</th>
                        
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materiels as $materiel)
                        <tr>
                            <td>{{ $materiel->nom }}</td>
                            <td>{{ $materiel->type }}</td>
                            <td>{{ $materiel->numero_serie }}</td>
                            <td>{{ $materiel->quantite }}</td> {{-- 🆕 Affichage de la quantité --}}
                            <td>{{ \Carbon\Carbon::parse($materiel->date_ajout)->format('d/m/Y') }}</td>
                            
                            <td class="no-print">
                                <a href="{{ route('materiel_ajout.edit', $materiel->id) }}" class="btn btn-sm btn-warning py-0 px-2 mb-1">✏️modifier</a>
                                <form action="{{ route('materiel_ajout.destroy', $materiel->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger py-0 px-2">🗑supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
