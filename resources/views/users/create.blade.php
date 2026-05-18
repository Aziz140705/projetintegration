@extends('layouts.app')

@section('title', 'Inscription - Agence Immo')

@section('content')

<div class="container py-5 my-4">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9 col-12">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <!-- Header attractif -->
                <div class="bg-primary text-white py-5 text-center position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle-x" style="margin-top: -60px;">
                        <div class="rounded-circle bg-white d-flex align-items-center justify-content-center shadow" style="width: 120px; height: 120px;">
                            <i class="fas fa-user-plus fa-4x text-primary"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-2 mt-5 pt-3">Créer votre compte</h2>
                    <p class="lead opacity-90 mb-0">Rejoignez des centaines de locataires et propriétaires en Tunisie</p>
                </div>

                <div class="card-body p-5 p-md-5">

                    @if (session('success'))
                        <div class="alert alert-primary alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf

                        <div class="row g-4">

                            <!-- Prénom -->
                            <div class="col-md-6">
                                <label for="prenom" class="form-label fw-medium">Prénom <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user"></i></span>
                                    <input type="text" name="prenom" id="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom') }}" required autofocus placeholder="Votre prénom">
                                    @error('prenom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nom -->
                            <div class="col-md-6">
                                <label for="nom" class="form-label fw-medium">Nom <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user"></i></span>
                                    <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required placeholder="Votre nom de famille">
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-12">
                                <label for="email" class="form-label fw-medium">Adresse email <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="exemple@domaine.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Téléphone (optionnel) -->
                            <div class="col-12">
                                <label for="telephone" class="form-label fw-medium">Téléphone</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-phone"></i></span>
                                    <input type="tel" name="telephone" id="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone') }}" placeholder="Ex: 98 123 456">
                                    @error('telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Mot de passe -->
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-medium">Mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Minimum 6 caractères">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirmation -->
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-medium">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Confirmez votre mot de passe">
                                </div>
                            </div>

                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-semibold py-3">
                                <i class="fas fa-user-plus me-2"></i> Créer mon compte
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted">
                                Déjà inscrit ? 
                                <a href="{{ route('auth.showLogin') }}" class="text-primary fw-medium text-decoration-none">
                                    Se connecter
                                </a>
                            </p>
                        </div>

                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <small class="text-muted">
                    En vous inscrivant, vous acceptez nos <a href="#" class="text-primary">conditions d'utilisation</a> et notre <a href="#" class="text-primary">politique de confidentialité</a>.
                </small>
            </div>

        </div>
    </div>
</div>

@endsection 