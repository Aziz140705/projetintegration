@extends('layouts.app')

@section('title', 'Modifier mon profil - ' . $user->full_name)

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <!-- Header -->
                <div class="bg-primary text-white py-5 text-center position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle-x mt-4">
                        <div class="user-avatar-large rounded-circle bg-white d-flex align-items-center justify-content-center shadow-lg" style="width: 120px; height: 120px; font-size: 4rem; color: #1e40af;">
                            {{ mb_substr($user->prenom ?? 'U', 0, 1) }}
                        </div>
                    </div>
                    <h2 class="fw-bold mb-2 mt-5 pt-4">Modifier mon profil</h2>
                    <p class="lead opacity-90">Mettez à jour vos informations personnelles</p>
                </div>

                <div class="card-body p-4 p-md-5">

                    <!-- Messages de succès/erreur -->
                    @if (session('success'))
                        <div class="alert alert-primary alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('users.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">

                            <!-- Prénom -->
                            <div class="col-md-6">
                                <label for="prenom" class="form-label fw-medium">Prénom <span class="text-danger">*</span></label>
                                <input type="text" name="prenom" id="prenom" class="form-control form-control-lg @error('prenom') is-invalid @enderror" value="{{ old('prenom', $user->prenom) }}" required autofocus>
                                @error('prenom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nom -->
                            <div class="col-md-6">
                                <label for="nom" class="form-label fw-medium">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom" id="nom" class="form-control form-control-lg @error('nom') is-invalid @enderror" value="{{ old('nom', $user->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-12">
                                <label for="email" class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Téléphone -->
                            <div class="col-12">
                                <label for="telephone" class="form-label fw-medium">Téléphone</label>
                                <input type="tel" name="telephone" id="telephone" class="form-control form-control-lg @error('telephone') is-invalid @enderror" value="{{ old('telephone', $user->telephone) }}" placeholder="Ex: 98 123 456">
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mot de passe (optionnel) -->
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-medium">Nouveau mot de passe (optionnel)</label>
                                <input type="password" name="password" id="password" class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Laissez vide si inchangé">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirmation mot de passe -->
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-medium">Confirmer le nouveau mot de passe</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg" placeholder="Confirmez si vous changez">
                            </div>

                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-semibold py-3">
                                <i class="fas fa-save me-2"></i> Enregistrer les modifications
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('profile') }}" class="text-muted text-decoration-none">
                                ← Retour au profil
                            </a>
                        </div>

                    </form>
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