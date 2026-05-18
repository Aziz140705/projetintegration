@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
<style>
.hero-content {
    animation: fadeUp 0.8s ease-out both;
}
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<section class="hero">
    <div class="container text-center hero-content">
        <h1 class="mb-3">
            Trouvez votre logement idéal
        </h1>
        <p class="mb-4">
            Des biens immobiliers sélectionnés avec soin, disponibles à la location
            partout en Tunisie.
        </p>

        <a href="{{ route('biens.index') }}" class="btn btn-primary btn-lg px-5 rounded-pill">
            Voir les biens disponibles
        </a>
    </div>
</section>
@endsection