@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg rounded-4 p-4 p-md-5">
                <h1 class="h2 fw-bold mb-4 text-center">Demander la location</h1>


                <form action="{{ route('contrats.store') }}" method="POST">
                    @csrf

                    @if(isset($bien))
                        <!-- Bien pré-sélectionné -->
                        <div class="mb-4 p-3 bg-light rounded">
                            <p class="text-muted mb-1">Bien demandé</p>
                            <p class="h5 fw-bold">{{ ucfirst($bien->type) }} - {{ $bien->ville }}</p>
                            <p class="text-success">{{ number_format($bien->prix_mensuel, 0, ',', ' ') }} DT/mois</p>
                            <input type="hidden" name="bien_id" value="{{ $bien->id }}">
                        </div>

                        <div class="mb-4 p-3 bg-light rounded">
                            <p class="text-muted mb-1">Propriétaire</p>
                            <p class="h6 fw-bold">{{ $bien->user->prenom }} {{ $bien->user->nom }}</p>
                        </div>
                    @elseif(isset($biens) && $biens->count() > 0)
                        <!-- Bien à sélectionner -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Bien immobilier *</label>
                            @error('bien_id')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                            <select name="bien_id" class="form-select @error('bien_id') is-invalid @enderror" required>
                                <option value="">Choisir un bien</option>
                                @foreach($biens as $b)
                                    <option value="{{ $b->id }}">
                                        {{ ucfirst($b->type) }} - {{ $b->ville }} ({{ number_format($b->prix_mensuel, 0, ',', ' ') }} DT/mois)
                                    </option>
                                @endforeach
                            </select>
                            @error('bien_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> Aucun bien disponible pour la location.
                        </div>
                    @endif

                    <!-- Dates -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date de début *</label>
                            @error('date_deb')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                            <input type="date" name="date_deb" id="date_deb" class="form-control @error('date_deb') is-invalid @enderror" value="{{ old('date_deb') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Durée (en mois) *</label>
                            @error('duree_mois')
                                <div class="text-danger small mb-1">{{ $message }}</div>
                            @enderror
                            <input type="number" name="duree_mois" id="duree_mois" class="form-control @error('duree_mois') is-invalid @enderror" min="1" max="60" value="{{ old('duree_mois', 12) }}" required>
                            <small class="text-muted">La location se fait uniquement par mois entiers</small>
                        </div>
                    </div>

                    <!-- Date de fin calculée automatiquement (readonly) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Date de fin prévue</label>
                        @error('date_fin')
                            <div class="text-danger small mb-1">{{ $message }}</div>
                        @enderror
                        <input type="text" id="date_fin_display" class="form-control bg-light @error('date_fin') is-invalid @enderror" readonly value="Sélectionnez une date de début et une durée">
                        <input type="hidden" name="date_fin" id="date_fin" value="{{ old('date_fin') }}">
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const dateDeb = document.getElementById('date_deb');
                            const dureeMois = document.getElementById('duree_mois');
                            const dateFinDisplay = document.getElementById('date_fin_display');
                            const dateFin = document.getElementById('date_fin');

                            function calculateEndDate() {
                                if (dateDeb.value && dureeMois.value) {
                                    const start = new Date(dateDeb.value);
                                    const months = parseInt(dureeMois.value);
                                    const end = new Date(start.getFullYear(), start.getMonth() + months, start.getDate());

                                    const day = String(end.getDate()).padStart(2, '0');
                                    const month = String(end.getMonth() + 1).padStart(2, '0');
                                    const year = end.getFullYear();

                                    dateFinDisplay.value = day + '/' + month + '/' + year;
                                    dateFin.value = year + '-' + month + '-' + day;
                                }
                            }

                            dateDeb.addEventListener('change', calculateEndDate);
                            dureeMois.addEventListener('input', calculateEndDate);
                            calculateEndDate();
                        });
                    </script>

                    <!-- Prix -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Prix mensuel proposé (DT) *</label>
                        @error('prix')
                            <div class="text-danger small mb-1">{{ $message }}</div>
                        @enderror
                        <input type="number" name="prix" step="0.01" class="form-control @error('prix') is-invalid @enderror" value="{{ old('prix') }}" required>
                    </div>

                    <!-- Message au propriétaire -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Message au propriétaire (optionnel)</label>
                        @error('message_locataire')
                            <div class="text-danger small mb-1">{{ $message }}</div>
                        @enderror
                        <textarea name="message_locataire" class="form-control @error('message_locataire') is-invalid @enderror" rows="4" placeholder="Présentez-vous, expliquez pourquoi vous êtes intéressé par ce bien...">{{ old('message_locataire') }}</textarea>
                    </div>

                    <!-- Boutons -->
                    <div class="d-flex gap-3 justify-content-center">
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="fas fa-paper-plane me-2"></i>Envoyer la demande
                        </button>
                        <a href="{{ isset($bien) ? route('biens.show', $bien) : route('biens.index') }}" class="btn btn-outline-secondary btn-lg px-5">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection