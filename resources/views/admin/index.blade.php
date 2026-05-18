@extends('layouts.app')

@section('title', 'Espace Administration')

@section('content')
<style>
    .admin-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        padding: 100px 0 80px;
        text-align: center;
    }
    .admin-title {
        font-size: 3.2rem;
        font-weight: 800;
        letter-spacing: -1px;
        background: linear-gradient(90deg, #1e40af, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .admin-subtitle {
        font-size: 1.3rem;
        max-width: 680px;
        margin: 0 auto;
        opacity: 0.9;
    }
    .admin-cards {
        padding: 80px 0;
        background: #f8fafc;
    }
    .admin-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: relative;
        height: 100%;
    }
    .admin-card:hover {
        transform: translateY(-16px) scale(1.04);
        box-shadow: 0 30px 60px rgba(30, 64, 175, 0.15);
    }
    .card-icon {
        font-size: 3.8rem;
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 1.5rem;
        transition: transform 0.5s ease;
    }
    .admin-card:hover .card-icon {
        transform: scale(1.15) rotate(8deg);
    }
    .card-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #0f172a;
    }
    .card-stats {
        font-size: 2.8rem;
        font-weight: 800;
        color: #1e40af;
        margin: 1rem 0;
    }
    @media (max-width: 992px) {
        .admin-title { font-size: 2.6rem; }
        .admin-card { margin-bottom: 2rem; }
    }
</style>

<!-- Bannière d'accueil admin -->
<section class="admin-hero">
    <div class="container">
        <h1 class="admin-title">Espace Administration</h1>
        <p class="admin-subtitle">Gérez vos utilisateurs, biens et contrats en toute simplicité</p>
    </div>
</section>

<!-- Cartes principales -->
<section class="admin-cards">
    <div class="container">
        <div class="row g-5 justify-content-center">
            <!-- Carte Utilisateurs -->
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('admin.users') }}" class="text-decoration-none">
                    <div class="admin-card text-center p-5">
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="card-title text-dark">Gérer les utilisateurs</h3>
                        <div class="card-stats">{{ $stats['users'] ?? '...' }}</div>
                        <p class="text-muted small">Voir, modifier ou supprimer les comptes</p>
                    </div>
                </a>
            </div>

            <!-- Carte Biens -->
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('admin.biens') }}" class="text-decoration-none">
                    <div class="admin-card text-center p-5">
                        <div class="card-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3 class="card-title text-dark">Gérer les biens</h3>
                        <div class="card-stats">{{ $stats['biens'] ?? '...' }}</div>
                        <p class="text-muted small">Tous les biens publiés sur la plateforme</p>
                    </div>
                </a>
            </div>

            <!-- Carte Contrats -->
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('admin.contrats') }}" class="text-decoration-none">
                    <div class="admin-card text-center p-5">
                        <div class="card-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3 class="card-title text-dark">Gérer les contrats</h3>
                        <div class="card-stats">{{ $stats['contrats'] ?? '...' }}</div>
                        <p class="text-muted small">Contrats en cours, approuvés, terminés</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection