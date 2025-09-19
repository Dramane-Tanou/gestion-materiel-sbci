@extends('layouts.materiels')

@section('title', 'Liste des matériels')

@section('content')
<style>
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(to bottom right, #f3f7fa, #ffffff);
        color: #333;
    }

    .page-title { font-weight: 700; font-size: 1.8rem; }
    .btn-custom { min-width: 140px; font-weight: 500; }
    .card-table { background-color: #fff; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.06); border-radius: 8px; }
    .table th, .table td { vertical-align: middle; font-size: 0.95rem; }

    .qr-wrapper svg, .qr-wrapper object { max-width: 100%; max-height: 100%; }
    .qr-wrapper { width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; }
    .btn-xs { font-size: 10px; padding: 2px 5px; }
    .table thead { background-color: #212529; color: white; }
    .fade-in { animation: fadeIn 0.7s ease-in-out; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity:1; transform: translateY(0); } }

    @media print {
        .no-print, .btn, .navbar, footer { display: none !important; }
        body { background: white !important; color: black !important; }
        table { font-size: 12px; border-collapse: collapse !important; width: 100% !important; }
        th, td { border: 1px solid black !important; padding: 6px; }
    }
</style>

<div class="container py-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">📦 Liste des affectations de matériels</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('materiels.create') }}" class="btn btn-success btn-custom no-print">+ Affecter</a>
            <button onclick="window.print()" class="btn btn-outline-dark btn-custom no-print">🖨️ Imprimer la liste</button>
            <button onclick="imprimerSelection()" class="btn btn-outline-primary btn-custom no-print">🖨️ Imprimer les QR sélectionnés</button>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('warning'))<div class="alert alert-warning">{!! session('warning') !!}</div>@endif

    <div class="card card-table p-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th style="width: 15%;">Nom</th>
                        <th style="width: 15%;">Type</th>
                        <th style="width: 20%;">Numéro de série</th>
                        <th style="width: 20%;">Affecté à</th>
                        <th style="width: 12%;">Date</th>
                        <th style="width: 13%;">QR Code</th>
                        <th class="no-print"><input type="checkbox" id="select-all" /></th>
                        <th style="width: 15%;" class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materiels as $materiel)
                        <tr>
                            <td>{{ $materiel->nom }}</td>
                            <td>{{ $materiel->type }}</td>
                            <td>{{ $materiel->numero_serie ?? 'Non défini' }}</td>
                            <td>{{ optional($materiel->employe)->nom_complet ?? 'Aucun' }}</td>
                            <td>{{ $materiel->date_affectation ? \Carbon\Carbon::parse($materiel->date_affectation)->format('d/m/Y') : 'Aucune' }}</td>
                            <td class="p-1">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="qr-wrapper" id="qr-{{ $materiel->id }}" data-nom="{{ $materiel->nom }}">
                                        {!! $materiel->qr_svg !!}
                                    </div>
                                    <small class="text-muted mt-1" style="font-size: 10px;">📱 Scanner ce code</small>
                                    <button onclick="imprimerQr({{ $materiel->id }}, '{{ $materiel->nom }}')" class="btn btn-sm btn-outline-primary btn-xs mt-1 no-print">
                                        🖨️ Imprimer QR
                                    </button>
                                </div>
                            </td>
                            <td class="no-print"><input type="checkbox" class="qr-checkbox" value="{{ $materiel->id }}"></td>
                            <td class="no-print">
                                <a href="{{ route('materiels.edit', $materiel->id) }}" class="btn btn-sm btn-warning py-0 px-2 mb-1">✏️modifier</a>
                                <form action="{{ route('materiels.destroy', $materiel->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" style="display:inline;">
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

@section('scripts')
<script>
// Impression individuelle avec nom du matériel
function imprimerQr(id, nom) {
    const qrContent = document.getElementById('qr-' + id).innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>QR Code</title>
                <style>
                    body { text-align:center; font-family: Arial, sans-serif; margin-top:50px; }
                    .qr-container { display:flex; justify-content:center; align-items:center; flex-direction:column; }
                    .qr-container svg, .qr-container img { width:200px; height:200px; }
                    .label { margin-top: 10px; font-size:14px; font-weight:bold; }
                </style>
            </head>
            <body>
                <div class="qr-container">
                    ${qrContent}
                    <div class="label">${nom}</div>
                </div>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}

// Tout sélectionner / désélectionner
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.qr-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Impression groupée avec noms
function imprimerSelection() {
    const selectedCheckboxes = Array.from(document.querySelectorAll('.qr-checkbox:checked'));
    if(selectedCheckboxes.length === 0){
        alert("⚠️ Veuillez sélectionner au moins un QR code !");
        return;
    }

    let content = "";
    selectedCheckboxes.forEach(cb => {
        const id = cb.value;
        const qrWrapper = document.getElementById('qr-' + id);
        const nom = qrWrapper.dataset.nom;
        content += `
            <div class="qr-container">
                ${qrWrapper.innerHTML}
                <div class="label">${nom}</div>
            </div>
        `;
    });

    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>QR Codes sélectionnés</title>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; }
                    .grid { display: flex; flex-wrap: wrap; justify-content: center; }
                    .qr-container { margin: 10px; text-align: center; }
                    .qr-container svg, .qr-container img { width:150px; height:150px; }
                    .label { margin-top: 8px; font-size:13px; font-weight:bold; }
                </style>
            </head>
            <body>
                <div class="grid">${content}</div>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}
</script>
@endsection
