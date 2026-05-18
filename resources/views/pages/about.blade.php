@extends('layouts.app')

@section('title', 'À propos de nous – Agence Immo')

@section('content')
<style>
    .visual {
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                    url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 120px 0;
        text-align: center;
    }

    .visual h1 {
        font-size: 3.5rem;
        font-weight: 900;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
    }

    .content-section {
        padding: 80px 0;
        background: #fff;
    }

    .content-section h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #1e40af;
    }

    .content-section p {
        font-size: 1.2rem;
        line-height: 1.8;
        color: #333;
    }

    .image-center {
        text-align: center;
        margin: 60px 0;
    }

    .image-center img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    @media (max-width: 768px) {
        .visual h1 {
            font-size: 2.5rem;
        }
        .content-section {
            padding: 50px 0;
        }
    }
</style>

<section class="visual">
    <div class="container">
        <h1>Agence Immo<br>L'HISTOIRE</h1>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2>Réseau d'agences immobilières en Tunisie</h2>

                <p>
                    Agence Immo a été fondée en 2023 avec une vision claire : offrir un service immobilier transparent, professionnel et accessible à tous les Tunisiens. 
                    Nous avons commencé avec une seule agence à Tunis, motivés par l'envie de changer la façon dont les gens achètent, vendent et louent des biens en Tunisie.
                </p>

                <p>
                    Aujourd'hui, nous sommes fiers d'être présents dans plusieurs gouvernorats (Tunis, Sousse, Monastir, Nabeul, Sfax, etc.) avec un réseau en constante expansion. 
                    Notre objectif reste le même : mettre le client au centre de tout, avec une relation de confiance et des solutions adaptées à chaque besoin.
                </p>

                <div class="image-center">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Agence Immo - Équipe et clients" class="img-fluid">
                    <p class="mt-3 text-muted">Notre équipe et nos clients – la force de notre réseau</p>
                </div>

                <h2>Nos valeurs</h2>
                <ul class="list-unstyled fs-5">
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-3"></i>Transparence totale dans toutes les transactions</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-3"></i>Accompagnement personnalisé et humain</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-3"></i>Expertise locale et connaissance du marché tunisien</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-primary me-3"></i>Innovation et outils modernes au service du client</li>
                </ul>

                <h2 class="mt-5">Notre ambition</h2>
                <p>
                    Nous voulons devenir le réseau immobilier de référence en Tunisie, présent dans toutes les grandes villes, avec des agences modernes et une équipe passionnée. 
                    Nous rêvons d'un marché immobilier tunisien plus juste, plus fluide et plus accessible à tous.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection