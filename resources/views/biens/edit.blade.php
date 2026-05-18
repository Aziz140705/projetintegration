@extends('layouts.app')

@section('title', 'Modifier : ' . $bien->type . ' à ' . $bien->ville)

@section('content')

<div class="container py-5">
    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-5">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ route('biens.index') }}" class="text-muted text-decoration-none">Biens</a></li>
            <li class="breadcrumb-item"><a href="{{ route('biens.show', $bien) }}" class="text-muted text-decoration-none">{{ ucfirst($bien->type) }} à {{ $bien->ville }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Modifier</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-light border-0 py-4 px-5">
                    <h1 class="h3 fw-bold mb-1">Modifier le bien</h1>
                    <p class="text-muted mb-0">Mettez à jour les informations de votre propriété</p>
                </div>

                <div class="card-body p-5">

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-5">
                            <strong>Attention :</strong> Veuillez corriger les erreurs suivantes
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('biens.update', $bien) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">

                        <!-- Ville -->
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Ville <span class="text-danger">*</span></label>
                            <select name="ville" required class="form-select form-select-lg rounded-3">
                                <option value="">Sélectionner une ville...</option>
                                <option value="Ariana" {{ old('ville', $bien->ville) == 'Ariana' ? 'selected' : '' }}>Ariana</option>
                                <option value="Béja" {{ old('ville', $bien->ville) == 'Béja' ? 'selected' : '' }}>Béja</option>
                                <option value="Ben Arous" {{ old('ville', $bien->ville) == 'Ben Arous' ? 'selected' : '' }}>Ben Arous</option>
                                <option value="Bizerte" {{ old('ville', $bien->ville) == 'Bizerte' ? 'selected' : '' }}>Bizerte</option>
                                <option value="Gabès" {{ old('ville', $bien->ville) == 'Gabès' ? 'selected' : '' }}>Gabès</option>
                                <option value="Gafsa" {{ old('ville', $bien->ville) == 'Gafsa' ? 'selected' : '' }}>Gafsa</option>
                                <option value="Jendouba" {{ old('ville', $bien->ville) == 'Jendouba' ? 'selected' : '' }}>Jendouba</option>
                                <option value="Kairouan" {{ old('ville', $bien->ville) == 'Kairouan' ? 'selected' : '' }}>Kairouan</option>
                                <option value="Kasserine" {{ old('ville', $bien->ville) == 'Kasserine' ? 'selected' : '' }}>Kasserine</option>
                                <option value="Kébili" {{ old('ville', $bien->ville) == 'Kébili' ? 'selected' : '' }}>Kébili</option>
                                <option value="Le Kef" {{ old('ville', $bien->ville) == 'Le Kef' ? 'selected' : '' }}>Le Kef</option>
                                <option value="Mahdia" {{ old('ville', $bien->ville) == 'Mahdia' ? 'selected' : '' }}>Mahdia</option>
                                <option value="La Manouba" {{ old('ville', $bien->ville) == 'La Manouba' ? 'selected' : '' }}>La Manouba</option>
                                <option value="Médenine" {{ old('ville', $bien->ville) == 'Médenine' ? 'selected' : '' }}>Médenine</option>
                                <option value="Monastir" {{ old('ville', $bien->ville) == 'Monastir' ? 'selected' : '' }}>Monastir</option>
                                <option value="Nabeul" {{ old('ville', $bien->ville) == 'Nabeul' ? 'selected' : '' }}>Nabeul</option>
                                <option value="Sfax" {{ old('ville', $bien->ville) == 'Sfax' ? 'selected' : '' }}>Sfax</option>
                                <option value="Sidi Bouzid" {{ old('ville', $bien->ville) == 'Sidi Bouzid' ? 'selected' : '' }}>Sidi Bouzid</option>
                                <option value="Siliana" {{ old('ville', $bien->ville) == 'Siliana' ? 'selected' : '' }}>Siliana</option>
                                <option value="Sousse" {{ old('ville', $bien->ville) == 'Sousse' ? 'selected' : '' }}>Sousse</option>
                                <option value="Tataouine" {{ old('ville', $bien->ville) == 'Tataouine' ? 'selected' : '' }}>Tataouine</option>
                                <option value="Tozeur" {{ old('ville', $bien->ville) == 'Tozeur' ? 'selected' : '' }}>Tozeur</option>
                                <option value="Tunis" {{ old('ville', $bien->ville) == 'Tunis' ? 'selected' : '' }}>Tunis</option>
                                <option value="Zaghouan" {{ old('ville', $bien->ville) == 'Zaghouan' ? 'selected' : '' }}>Zaghouan</option>
                            </select>
                        </div>

                            <!-- Adresse -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Adresse complète <span class="text-danger">*</span></label>
                                <input type="text" name="adresse" value="{{ old('adresse', $bien->adresse) }}" required class="form-control form-control-lg rounded-3">
                            </div>

                            <!-- Prix -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Prix mensuel (DT) <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <input type="number" name="prix_mensuel" step="0.01" value="{{ old('prix_mensuel', $bien->prix_mensuel) }}" required class="form-control rounded-3">
                                    <span class="input-group-text bg-light">DT</span>
                                </div>
                            </div>

                            <!-- Surface -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Surface (m²) <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <input type="number" name="surface" step="0.01" value="{{ old('surface', $bien->surface) }}" required class="form-control rounded-3">
                                    <span class="input-group-text bg-light">m²</span>
                                </div>
                            </div>

                            <!-- Type -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Type de bien <span class="text-danger">*</span></label>
                                <select name="type" required class="form-select form-select-lg rounded-3">
                                    <option value="">Sélectionner...</option>
                                    <option value="studio"      {{ old('type', $bien->type) == 'studio'      ? 'selected' : '' }}>Studio</option>
                                    <option value="appartement" {{ old('type', $bien->type) == 'appartement' ? 'selected' : '' }}>Appartement</option>
                                    <option value="maison"      {{ old('type', $bien->type) == 'maison'      ? 'selected' : '' }}>Maison</option>
                                    <option value="villa"       {{ old('type', $bien->type) == 'villa'       ? 'selected' : '' }}>Villa</option>
                                </select>
                            </div>
                            <!-- Chambres -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Nombre de chambres <span class="text-danger">*</span></label>
                                <input type="number" name="chambres" min="0" value="{{ old('chambres', $bien->chambres) }}" required class="form-control form-control-lg rounded-3">
                            </div>
                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-medium">Description détaillée</label>
                                <textarea name="description" rows="6" class="form-control rounded-3">{{ old('description', $bien->description) }}</textarea>
                            </div>

                            <!-- Photos actuelles -->
                            <div class="col-12">
                                <label class="form-label fw-medium">Photos actuelles</label>
                                @if($bien->images && is_array($bien->images) && count($bien->images))
                                    <div class="row g-3">
                                        @foreach($bien->images as $image)
                                            <div class="col-6 col-md-4 col-lg-3">
                                                <div class="ratio ratio-1x1 rounded-3 overflow-hidden border">
                                                    <img src="{{ asset('storage/' . $image) }}" alt="Photo" class="object-cover">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted fst-italic">Aucune photo pour le moment</p>
                                @endif
                            </div>

                            <!-- Ajouter photos -->
                            <div class="col-12">
                                <label class="form-label fw-medium">Ajouter de nouvelles photos (remplace les anciennes)</label>
                                <input type="file" name="images[]" multiple accept="image/*" class="form-control form-control-lg rounded-3">
                                <div class="form-text text-muted mt-2">
                                    Formats acceptés : JPG, PNG, WEBP – plusieurs fichiers possibles
                                </div>
                            </div>

                        </div>

                        <!-- Boutons -->
                        <div class="d-flex flex-column flex-sm-row gap-3 mt-5">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 flex-fill">   
                                <i class="fas fa-save me-2"></i> Enregistrer les modifications
                            </button>
                            <a href="{{ route('biens.show', $bien) }}" class="btn btn-outline-secondary btn-lg rounded-pill px-5 flex-fill text-center">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection