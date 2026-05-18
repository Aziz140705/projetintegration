@extends('layouts.app')

@section('title', 'Mon profil - ' . $user->full_name)

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <!-- Header profil -->
                <div class="bg-primary text-white py-5 text-center position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle-x mt-4">
                        <div class="user-avatar-large rounded-circle bg-white d-flex align-items-center justify-content-center shadow-lg" style="width: 140px; height: 140px; font-size: 4.5rem; font-weight: bold; color: #1e40af;">
                            {{ mb_substr($user->prenom ?? 'U', 0, 1) }}
                        </div>
                    </div>
                </div>
                <div class="card-body p-5 pt-5 mt-5 text-center">
                    <h2 class="fw-bold mb-2">{{ $user->full_name }}</h2>
                    <p class="text-muted mb-4">
                        <i class="fas fa-envelope me-2"></i> {{ $user->email }}
                    </p>
                    @if($user->telephone)
                        <p class="text-muted mb-4">
                            <i class="fas fa-phone me-2"></i> {{ $user->telephone }}
                        </p>
                    @endif
                    <p class="mb-4">
                        <span class="badge bg-primary px-3 py-2 fs-6">
                            {{ ucfirst($user->role ?? 'Utilisateur') }}
                        </span>
                    </p>
                    <hr class="my-4 w-50 mx-auto">
                    <!-- Infos supplémentaires ou actions -->
                    <div class="row g-4 mt-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body text-center py-4">
                                    <i class="fas fa-file-contract fa-3x text-primary mb-3"></i>
                                    <h5>Mes contrats</h5>
                                    <p class="text-muted mb-0">{{ $user->contrats->count() }} contrat(s)</p>
                                    <a href="{{ route('contrats.index') }}" class="btn btn-outline-primary btn-sm mt-3">
                                        Voir mes contrats
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body text-center py-4">
                                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                                    <h5>Membre depuis</h5>
                                    <p class="text-muted mb-0">{{ $user->created_at?->format('d M Y') ?? 'Inconnu' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Bouton édition (optionnel pour plus tard) -->
                    <!-- Bouton édition -->
                    <div class="mt-5">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-primary px-5 py-3 rounded-pill">
                            <i class="fas fa-edit me-2"></i> Modifier mon profil
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .user-avatar-large {
        box-shadow: 0 10px 30px rgba(25,135,84,0.35);
        transition: transform 0.3s ease;
    }
    .user-avatar-large:hover {
        transform: scale(1.05);
    }
</style>

@endsection