@extends('layouts.historique')

@section('content')
<div class="container py-4">
    <h2 class="text-primary mb-3">
        📄 Historique 
        @if(request()->has('tous'))
            (Tous les utilisateurs)
        @else
            du {{ Auth::user()->name ?? Auth::user()->email }}
        @endif
    </h2>

    {{-- 🔍 Formulaire de filtrage --}}
    <form method="GET" action="{{ route('historique.index') }}" class="row g-3 mb-4 no-print">
        <div class="col-md-3">
            <label class="form-label">Date début</label>
            <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Date fin</label>
            <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">🔎 Filtrer</button>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <a href="{{ route('historique.index') }}" class="btn btn-outline-secondary w-100">♻️ Réinitialiser</a>
        </div>
    </form>

    {{-- 🧭 Boutons actions --}}
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        @if(request()->has('tous'))
            <a href="{{ route('historique.index', array_filter(request()->except('tous'))) }}" class="btn btn-outline-primary">
                👤 Voir uniquement mon historique
            </a>
        @else
            <a href="{{ route('historique.index', array_merge(request()->all(), ['tous' => 1])) }}" class="btn btn-primary">
                🌐 Voir tout l’historique
            </a>
        @endif

        {{-- 🖨️ Impression --}}
        <button onclick="window.print()" class="btn btn-outline-success">🖨️ Imprimer</button>
    </div>

    {{-- 📜 Historique --}}
    @if($historiques->isEmpty())
        <div class="alert alert-info text-center">Aucun historique disponible pour les filtres appliqués.</div>
    @else
        <div class="table-responsive print-full">
            <table class="table table-hover table-bordered text-center align-middle shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Matériel</th>
                        <th>Type</th>
                        <th>Employé</th>
                        <th>Utilisateur</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($historiques as $histo)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($histo->date_action)->format('d/m/Y H:i') }}</td>
                            <td><span class="badge bg-info text-dark">{{ $histo->action }}</span></td>
                            <td>{{ $histo->materiel_nom }}</td>
                            <td>{{ $histo->materiel_type }}</td>
                            <td>{{ $histo->employe_nom ?? '-' }}</td>
                            <td>
                                <span class="badge bg-dark">
                                    {{ $histo->utilisateur }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- 🖨️ CSS impression --}}
<style>
    @media print {
        .no-print, .navbar, footer {
            display: none !important;
        }
        body {
            background: white !important;
            color: black !important;
        }
        .print-full {
            max-height: none !important;
            overflow: visible !important;
        }
        table {
            font-size: 12px;
            border-collapse: collapse !important;
            width: 100% !important;
        }
        th, td {
            border: 1px solid black !important;
            padding: 6px;
        }
    }
</style>
@endsection
