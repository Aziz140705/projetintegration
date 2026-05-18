@extends('layouts.app')

@section('title', 'Ajouter un bien immobilier')

@section('content')

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="text-center mb-5">
                <h1 class="fw-bold display-6">Publier un nouveau bien</h1>
                <p class="text-muted mt-2">
                    Ajoutez votre propriété en quelques clics et touchez rapidement des locataires sérieux.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Veuillez corriger les erreurs :</strong>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('biens.store') }}" method="POST" enctype="multipart/form-data" class="card shadow-lg border-0 p-4 rounded-4">
                @csrf

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ville *</label>
                        <select name="ville" class="form-select" required>
                            <option value="">Sélectionnez une ville</option>
                            <option value="Ariana" {{ old('ville') == 'Ariana' ? 'selected' : '' }}>Ariana</option>
                            <option value="Béja" {{ old('ville') == 'Béja' ? 'selected' : '' }}>Béja</option>
                            <option value="Ben Arous" {{ old('ville') == 'Ben Arous' ? 'selected' : '' }}>Ben Arous</option>
                            <option value="Bizerte" {{ old('ville') == 'Bizerte' ? 'selected' : '' }}>Bizerte</option>
                            <option value="Gabès" {{ old('ville') == 'Gabès' ? 'selected' : '' }}>Gabès</option>
                            <option value="Gafsa" {{ old('ville') == 'Gafsa' ? 'selected' : '' }}>Gafsa</option>
                            <option value="Jendouba" {{ old('ville') == 'Jendouba' ? 'selected' : '' }}>Jendouba</option>
                            <option value="Kairouan" {{ old('ville') == 'Kairouan' ? 'selected' : '' }}>Kairouan</option>
                            <option value="Kasserine" {{ old('ville') == 'Kasserine' ? 'selected' : '' }}>Kasserine</option>
                            <option value="Kébili" {{ old('ville') == 'Kébili' ? 'selected' : '' }}>Kébili</option>
                            <option value="Le Kef" {{ old('ville') == 'Le Kef' ? 'selected' : '' }}>Le Kef</option>
                            <option value="Mahdia" {{ old('ville') == 'Mahdia' ? 'selected' : '' }}>Mahdia</option>
                            <option value="La Manouba" {{ old('ville') == 'La Manouba' ? 'selected' : '' }}>La Manouba</option>
                            <option value="Médenine" {{ old('ville') == 'Médenine' ? 'selected' : '' }}>Médenine</option>
                            <option value="Monastir" {{ old('ville') == 'Monastir' ? 'selected' : '' }}>Monastir</option>
                            <option value="Nabeul" {{ old('ville') == 'Nabeul' ? 'selected' : '' }}>Nabeul</option>
                            <option value="Sfax" {{ old('ville') == 'Sfax' ? 'selected' : '' }}>Sfax</option>
                            <option value="Sidi Bouzid" {{ old('ville') == 'Sidi Bouzid' ? 'selected' : '' }}>Sidi Bouzid</option>
                            <option value="Siliana" {{ old('ville') == 'Siliana' ? 'selected' : '' }}>Siliana</option>
                            <option value="Sousse" {{ old('ville') == 'Sousse' ? 'selected' : '' }}>Sousse</option>
                            <option value="Tataouine" {{ old('ville') == 'Tataouine' ? 'selected' : '' }}>Tataouine</option>
                            <option value="Tozeur" {{ old('ville') == 'Tozeur' ? 'selected' : '' }}>Tozeur</option>
                            <option value="Tunis" {{ old('ville') == 'Tunis' ? 'selected' : '' }}>Tunis</option>
                            <option value="Zaghouan" {{ old('ville') == 'Zaghouan' ? 'selected' : '' }}>Zaghouan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Adresse complète *</label>
                        <input type="text" name="adresse" value="{{ old('adresse') }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prix mensuel (DT) *</label>
                        <div class="input-group">
                            <input type="number" name="prix_mensuel" step="0.01" value="{{ old('prix_mensuel') }}" class="form-control" required>
                            <span class="input-group-text">DT</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Surface (m²) *</label>
                        <div class="input-group">
                            <input type="number" name="surface" step="0.01" value="{{ old('surface') }}" class="form-control" required>
                            <span class="input-group-text">m²</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Type de bien *</label>
                        <select name="type" class="form-select" required>
                            <option value="">Sélectionnez un type</option>
                            <option value="studio">Studio</option>
                            <option value="appartement">Appartement</option>
                            <option value="maison">Maison</option>
                            <option value="villa">Villa</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre de chambres *</label>
                        <input type="number" name="chambres" min="0" value="{{ old('chambres', 1) }}" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Description détaillée</label>
                        <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Photos du bien</label>
                        <input type="file" name="images[]" multiple class="form-control">
                        <small class="text-muted">PNG, JPG, WEBP jusqu'à 10 Mo</small>
                    </div>

                </div>

                <div class="mt-5 d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-plus-circle me-2"></i> Publier le bien
                    </button>

                    <a href="{{ route('biens.index') }}" class="btn btn-outline-secondary btn-lg px-5">
                        Annuler
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection