<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Gestion Matériels</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
   <style>
    body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(to bottom right, #f3f7fa, #ffffff);
    color: #333;
}
.navbar-brand {
    font-weight: bold;
    font-size: 1.4rem;
    color: #0d6efd !important;
}
.stat-card {
    transition: transform 0.2s ease;
    border: none;
    background-color: #fff;
}
.stat-card:hover {
    transform: scale(1.03);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}
.action-btn {
    min-width: 200px;
    font-weight: 500;
}
.footer {
    text-align: center;
    font-size: 0.9rem;
    color: #888;
    margin-top: 60px;
}
.emoji {
    font-size: 2rem;
}

   </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <!-- Remplacement du texte par le logo -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="/img/page_accueil.jpg" alt="Logo SBCI" class="rounded-logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav me-auto gap-3">
                <li class="nav-item"><a class="nav-link" href="/employes">👥 Unités/employés</a></li>
                <li class="nav-item"><a class="nav-link" href="/materiel_ajout">📥 Ajouter Matériel</a></li>
                <li class="nav-item"><a class="nav-link" href="/materiels">🔄 Attribution</a></li>
                <li class="nav-item"><a class="nav-link" href="/historique">📄 Historique des actions</a></li>
                <li class="nav-item"><a class="nav-link" href="/fiches_suivi">📄 Fiches de suivi</a></li>
            </ul>

            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">🚪 Se déconnecter</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    .rounded-logo {
        height: 50px;      /* ajuste la taille du logo */
        width: auto;
        border-radius: 12px; /* arrondi des coins */
        object-fit: cover;  /* évite la déformation */
    }
    body {
    background: linear-gradient(135deg, #f5f7fa, #c3cfe2); /* dégradé moderne */
    font-family: 'Inter', sans-serif;
}

</style>


<div class="container py-5">
    <h1 class="text-center fw-bold mb-2">📦 Gestion des Matériels</h1>
    <p class="text-center text-muted mb-5">Suivez, attribuez et gérez efficacement tous les équipements du personnel.</p>

    <div class="row g-4 text-center mb-5">
        @php
            $stats = [
                ['👨‍💼', 'Unités/employés', $nombreEmployes, 'text-primary'],
                ['📱', 'Matériel total', $nombreMateriels, 'text-success'],
                ['✅', 'Attribués', $attribuerMateriels, 'text-warning'],
                ['📦', 'Disponibles', $Disponible, 'text-info'],
            ];
        @endphp

        @foreach ($stats as [$icon, $label, $value, $color])
            <div class="col-md-3">
                <div class="card stat-card shadow-sm">
                    <div class="card-body">
                        <div class="emoji">{{ $icon }}</div>
                        <h6 class="mt-2">{{ $label }}</h6>
                        <h3 class="{{ $color }}">{{ $value }}</h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h4 class="text-center mb-4">🎯 Actions rapides</h4>
    <div class="d-flex justify-content-center flex-wrap gap-3 mb-5">
        <a href="/employes" class="btn btn-outline-primary action-btn">👥 Gérer </a>
        <a href="/materiel_ajout" class="btn btn-outline-success action-btn">📥 Ajouter un matériel</a>
        <a href="/materiels" class="btn btn-outline-dark action-btn">🔄 Affecter un matériel</a>
      <a href="{{ route('fiches_suivi.all') }}" class="btn btn-outline-dark action-btn">  📋 Fiches de suivi</a>


        <a href="/historique" class="btn btn-outline-secondary action-btn">📄 Voir l'historique</a>

        <!-- Boutons dynamiques des fiches de suivi 
        @foreach($materiels as $materiel)
            <a href="{{ route('fiche_suivi.index', $materiel->id) }}" class="btn btn-outline-info action-btn">
                📋 Suivi {{ $materiel->nom }}
            </a>
        @endforeach
    </div>
                       -->

   <div class="footer text-center" style="text-align: center; padding: 10px;">
        &copy; {{ date('Y') }} - | Application de gestion des matériels
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
<script>
    function quitterApp() {
        if (confirm("Voulez-vous vraiment quitter l'application ?")) {
            window.open('', '_self');
            window.close();
            window.location.href = "https://google.com";
        }
    }
</script>
</body>
</html>
