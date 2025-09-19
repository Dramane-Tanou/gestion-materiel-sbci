<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Gestion des Matériels')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Ton CSS -->
    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">


</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
           <a class="navbar-brand d-flex align-items-center" href="accueil">
            <img src="/img/page_accueil.jpg" alt="Logo SBCI" class="rounded-logo">
        </a>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto gap-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('employes.index') }}">👥 Unités</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('materiel_ajout.index') }}">📥 Ajouter Matériel</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('materiels.index') }}">🔄 Attribution</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('historique.index') }}">📄 Historique</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('fiches_suivi.all') }}">📋 Fiches de suivi</a></li>
                </ul>

                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">🚪 Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu dynamique -->
    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center text-muted py-3">
        &copy; {{ date('Y') }} - Application de gestion SBCI
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
