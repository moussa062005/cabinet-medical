{{-- Layout principal : toutes les vues étendent ce fichier avec @extends('layouts.app') --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabinet Médical</title>

    {{-- Bootstrap CSS : framework pour le design et la mise en page --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons : bibliothèque d'icônes --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Couleur de fond générale de la page */
        body { background-color: #f8f9fa; }

        /* Style de la barre de navigation latérale */
        .sidebar {
            min-height: 100vh;   /* Prend toute la hauteur de l'écran */
            background: #1a5276; /* Couleur bleu foncé */
            padding-top: 20px;
        }

        /* Style des liens dans la sidebar */
        .sidebar a {
            color: #d6eaf8;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 10px;
            transition: background 0.2s; /* Animation au survol */
        }

        /* Style au survol et lien actif */
        .sidebar a:hover, .sidebar a.active {
            background: #2980b9;
            color: white;
        }

        /* Style du titre de la sidebar */
        .sidebar .brand {
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
            padding: 10px 20px 20px;
            border-bottom: 1px solid #2980b9;
            margin-bottom: 10px;
        }

        /* Espacement du contenu principal */
        .main-content { padding: 30px; }
    </style>
</head>
<body>
<div class="d-flex">

    {{-- SIDEBAR : barre de navigation latérale --}}
    <div class="sidebar" style="width: 250px; min-width: 250px;">

        {{-- Titre de l'application --}}
        <div class="brand">
            <i class="bi bi-heart-pulse"></i> Cabinet Médical
        </div>

        {{-- Lien Patients : active si on est sur une page patients --}}
        <a href="{{ route('patients.index') }}"
           class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Patients
        </a>

        {{-- Lien Médecins --}}
        <a href="{{ route('medecins.index') }}"
           class="{{ request()->routeIs('medecins.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Médecins
        </a>

        {{-- Lien Rendez-vous --}}
        <a href="{{ route('rendez-vous.index') }}"
           class="{{ request()->routeIs('rendez-vous.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Rendez-vous
        </a>

        {{-- Lien Dossiers médicaux --}}
        <a href="{{ route('dossiers.index') }}"
           class="{{ request()->routeIs('dossiers.*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i> Dossiers médicaux
        </a>

        {{-- Lien Ordonnances --}}
        <a href="{{ route('ordonnances.index') }}"
           class="{{ request()->routeIs('ordonnances.*') ? 'active' : '' }}">
            <i class="bi bi-file-medical"></i> Ordonnances
        </a>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="flex-grow-1 main-content">

        {{-- Message de succès affiché après une action (ajout, modification, suppression) --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Zone de contenu : remplacée par le contenu de chaque vue --}}
        @yield('content')
        
    </div>
</div>

{{-- Bootstrap JS : nécessaire pour les composants interactifs (alertes, modals...) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>