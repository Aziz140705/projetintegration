@extends('layouts.app')

@section('title', 'Connexion - Agence Immo')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-lg border-0 rounded-4 p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:70px;height:70px;font-size:30px;">
                        🏡
                    </div>
                    <h3 class="fw-bold">Bienvenue de retour</h3>
                    <p class="text-muted">Connectez-vous à votre compte</p>
                </div>

                {{-- Errors --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">
                            Se souvenir de moi
                        </label>
                    </div>

                    <button class="btn btn-primary w-100">
                        Se connecter
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="small">
                        Pas de compte ?
                        <a href="{{ route('users.create') }}" class="fw-bold text-primary">
                            S'inscrire
                        </a>
                    </p>
                </div>

                <div class="text-center mt-3 text-muted small">
                    En continuant, vous acceptez nos
                    <a href="#">Conditions</a> et
                    <a href="#">Politique de confidentialité</a>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection