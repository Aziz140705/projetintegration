<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Agence Immo – Locations en Tunisie')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @yield('styles')

    <style>
    :root {
        --primary: #1e40af;
        --primary-dark: #1e3a8a;
        --primary-light: #dbeafe;
        --accent: #059669;
        --accent-light: #10b981;
        --text-dark: #0f172a;
        --text-muted: #475569;
        --bg-light: #f8fafc;
    }

    body {
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        background: var(--bg-light);
        color: var(--text-dark);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    main { flex: 1; }

    .navbar {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        border-bottom: 1px solid rgba(30, 64, 175, 0.08);
    }

    .navbar-brand {
        font-weight: 800;
        font-size: clamp(1.45rem, 4vw, 1.65rem);
        color: var(--primary) !important;
        transition: transform 0.3s ease;
    }
    .navbar-brand:hover { transform: scale(1.03); }

    .nav-link {
        font-weight: 500;
        color: var(--text-dark) !important;
        padding: 0.65rem 1rem !important;
        transition: color 0.25s ease;
    }
    .nav-link:hover { color: var(--primary) !important; }

    .user-avatar {
        width: 38px;
        height: 38px;
        font-size: 1.1rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary), #3b82f6);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 3px 10px rgba(30, 64, 175, 0.25);
    }

    .user-name { font-size: 0.95rem; font-weight: 600; }

    .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        min-width: 210px;
    }
    .dropdown-item {
        padding: 0.7rem 1.3rem;
        transition: background 0.2s;
    }
    .dropdown-item:hover { background-color: rgba(30, 64, 175, 0.08); }

    .hero {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        min-height: 70vh;
        display: flex;
        align-items: center;
        text-align: center;
        padding: 4rem 1rem;
    }
    .hero h1 {
        font-size: clamp(2.5rem, 6vw, 3.8rem);
        font-weight: 800;
        letter-spacing: -1px;
    }
    .hero p {
        font-size: clamp(1.1rem, 3vw, 1.3rem);
        max-width: 750px;
        margin: 1.5rem auto;
        opacity: 0.95;
    }

    .card-bien, .property-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    }
    .card-bien:hover, .property-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(30, 64, 175, 0.15);
    }

    footer {
        background: linear-gradient(to bottom, #1a202c, #0f172a);
        color: #cbd5e1;
        padding: 3rem 1rem 2rem;
        margin-top: auto;
    }

    .badge-type {
        background: var(--accent);
        font-weight: 600;
        padding: 0.4em 1em;
        border-radius: 50px;
    }
    
    .btn-success, .btn-filter, .btn-search, .btn-primary {
        background: var(--primary) !important;
        border-color: var(--primary) !important;
        color: white !important;
    }
    .btn-success:hover, .btn-filter:hover, .btn-search:hover, .btn-primary:hover {
        background: var(--primary-dark) !important;
        border-color: var(--primary-dark) !important;
    }

    .btn-outline-success, .btn-outline-primary {
        color: var(--primary) !important;
        border-color: var(--primary) !important;
    }
    .btn-outline-success:hover, .btn-outline-primary:hover {
        background: var(--primary) !important;
        color: white !important;
    }

    .text-success { color: var(--accent) !important; }
    .bg-success { background: var(--accent) !important; }
    .text-primary { color: var(--primary) !important; }
    .bg-primary { background: var(--primary) !important; }

    .admin-card .card-icon {
        background: linear-gradient(135deg, var(--accent-light), #34d399);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .admin-card .card-stats { color: var(--accent); }

    .price-big {
        font-size: 1.7rem;
        font-weight: 700;
        color: var(--primary);
    }

    @media (max-width: 576px) {
        .navbar-brand { font-size: 1.35rem; }
        .nav-link { padding: 0.55rem 0.8rem !important; font-size: 0.95rem; }
        .hero { min-height: 60vh; padding: 3rem 1rem; }
        .dropdown-menu { min-width: 190px; }
    }
    </style>
</head>

<body class="d-flex flex-column">

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-house-chimney me-2"></i> Agence Immo
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-center gap-1 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('biens.index') }}">Acceuil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">À propos</a>
                    </li>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item ms-lg-3">
                                <a class="nav-link fw-semibold" href="{{ route('admin.index') }}">
                                    <i class="fas fa-crown me-2 text-warning"></i> Admin
                                </a>
                            </li>
                        @endif

                        {{-- Notifications --}}
                        @php
                            $notifCount = App\Models\Notification::where('user_id', auth()->id())->where('lu', false)->count();
                            $notifs = App\Models\Notification::where('user_id', auth()->id())->orderBy('created_at', 'desc')->limit(5)->get();
                        @endphp
                        <li class="nav-item dropdown ms-lg-2">
                            <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell fa-lg"></i>
                                @if($notifCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">
                                        {{ $notifCount }}
                                    </span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notifDropdown" style="min-width:320px; max-width:360px;">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Notifications</span>
                                    <div class="d-flex gap-2">
                                        @if($notifCount > 0)
                                            <a href="{{ route('notifications.lireTout') }}" class="text-decoration-none small">Tout lire</a>
                                        @endif
                                        @if($notifs->count() > 0)
                                            <form action="{{ route('notifications.supprimerTout') }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer toutes les notifications ?');">
                                                @csrf
                                                <button type="submit" class="btn btn-link text-danger p-0 small text-decoration-none">Tout supprimer</button>
                                            </form>
                                        @endif
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @forelse($notifs as $notif)
                                    <li>
                                        <a href="{{ route('contrats.show', $notif->contrat_id) }}" class="dropdown-item d-flex align-items-start gap-2 py-2 {{ $notif->lu ? 'opacity-60' : 'fw-medium' }}">
                                            <div class="flex-shrink-0 mt-1">
                                                @if($notif->type === 'nouvelle_demande')
                                                    <i class="fas fa-handshake text-primary"></i>
                                                @elseif($notif->type === 'demande_acceptee')
                                                    <i class="fas fa-check-circle text-success"></i>
                                                @elseif($notif->type === 'validation_admin')
                                                    <i class="fas fa-user-shield text-warning"></i>
                                                @elseif($notif->type === 'contrat_approuve')
                                                    <i class="fas fa-file-signature text-success"></i>
                                                @else
                                                    <i class="fas fa-bell text-muted"></i>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1" style="font-size:0.85rem; line-height:1.4;">
                                                <div class="text-dark">{{ $notif->message }}</div>
                                                <div class="text-muted" style="font-size:0.75rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                            </div>
                                            @if(!$notif->lu)
                                                <span class="flex-shrink-0"><i class="fas fa-circle text-primary" style="font-size:6px;"></i></span>
                                            @endif
                                        </a>
                                    </li>
                                @empty
                                    <li class="dropdown-item text-center text-muted py-3">Aucune notification</li>
                                @endforelse
                                <li><hr class="dropdown-divider"></li>
                                <li class="text-center">
                                    <a href="{{ route('notifications.index') }}" class="dropdown-item text-primary small">Voir toutes les notifications</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center p-1 p-lg-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="d-flex align-items-center gap-2 gap-lg-3">
                                    <div class="user-avatar">
                                        {{ Str::upper(mb_substr(auth()->user()->prenom ?? auth()->user()->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="user-name d-none d-md-inline">
                                        {{ auth()->user()->prenom ?? '' }} {{ auth()->user()->nom ?? '' }}
                                    </span>
                                </div>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="fas fa-user-circle me-2 text-primary"></i>
                                        Mon profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('contrats.index') }}">
                                        <i class="fas fa-file-contract me-2 text-primary"></i>
                                        Mes contrats
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-right-from-bracket me-2"></i>
                                            Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-2 ms-lg-3">
                            <a class="btn btn-primary px-3 px-lg-4 py-2 rounded-pill fw-medium" href="{{ route('login') }}">
                                Connexion
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div style="height: 76px;"></div>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="text-center">
        <div class="container">
            <h5 class="fw-bold mb-3">Agence Immo</h5>
            <p class="mb-2 opacity-85">Votre partenaire de confiance pour la location immobilière en Tunisie</p>
            <p class="small opacity-75 mb-0">© {{ date('Y') }} – Tous droits réservés</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    @yield('scripts')
</body>
</html>