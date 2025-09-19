@extends('layouts.employes')

@section('content')

{{-- 🌈 Style amélioré + impression ciblée --}}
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
        min-width: 160px;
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
        .no-print, .no-print * {
            display: none !important;
        }

        .d-print-block {
            display: block !important;
        }

        body {
            background: white !important;
            color: #000;
        }

        .print-full {
            max-height: none !important;
            overflow: visible !important;
        }

        table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse !important;
        }

        th, td {
            border: 1px solid #000 !important;
            padding: 4px 8px;
        }
    }
</style>

{{-- 🧾 Contenu principal --}}
<div class="container py-4 fade-in">

    {{-- En-tête et boutons (masqués à l’impression) --}}
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h2 class="section-title">👨‍💼 Liste des unités/employés</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('employes.create') }}" class="btn btn-outline-primary btn-custom">➕ Ajouter unité/employé</a>
            <button onclick="window.print()" class="btn btn-outline-success btn-custom">🖨️ Imprimer</button>
        </div>
    </div>

    {{-- Titre visible uniquement lors de l’impression --}}
    <h2 class="text-center d-none d-print-block mb-3 fw-bold">👨‍💼 Liste des unités</h2>

    {{-- Message de succès (non imprimé) --}}
    @if(session('success'))
        <div class="alert alert-success no-print">{{ session('success') }}</div>
    @endif

    {{-- Table --}}
    <div class="card card-table p-3">
        <div class="table-responsive print-full">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Nom du Gérant</th>
                        <th>secteur</th>
                        <th>Unité de/du :</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Matricule</th>
                        <th>Date </th>
                        <th class="no-print">Actions</th> {{-- ❌ Masqué à l’impression --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employes as $emp)
                        <tr>
                            <td>{{ $emp->nom_complet }}</td>
                            <td>{{ $emp->poste }}</td>
                            <td>{{ $emp->departement }}</td>
                            <td>{{ $emp->telephone }}</td>
                            <td>{{ $emp->email }}</td>
                            <td>{{ $emp->matricule }}</td>
                            <td>{{ \Carbon\Carbon::parse($emp->date_embauche)->format('d/m/Y') }}</td>
                            <td class="no-print">
                                <a href="{{ route('employes.edit', $emp->id) }}" class="btn btn-sm btn-warning py-0 px-2 mb-1">✏️</a>
                                <form action="{{ route('employes.destroy', $emp->id) }}" method="POST" onsubmit="return confirm('Supprimer ?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger py-0 px-2">🗑️</button>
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
