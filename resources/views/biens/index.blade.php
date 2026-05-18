@extends('layouts.app')

@section('title', 'Tous les biens - Location Tunisie')

@section('content')

<style>
    :root {
        --primary: #1e40af;
        --primary-dark: #1e3a8a;
        --accent: #1e40af;
    }

    .hero-listings {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        min-height: 28vh;
        display: flex;
        align-items: center;
        color: white;
    }

    .filter-bar {
        background: white;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        position: sticky;
        top: 76px;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        padding: 0.75rem 0;
    }

    /* === FILTRES EN UNE LIGNE === */
    .filter-form {
        display: flex;
        flex-wrap: nowrap;
        align-items: flex-end;
        gap: 0.5rem;
    }

    .filter-group {
        flex: 1 1 auto;
        min-width: 0;
    }

    .filter-group label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.25rem;
        display: block;
        white-space: nowrap;
    }

    .filter-group .form-control,
    .filter-group .form-select {
        height: 38px;
        padding: 0.375rem 0.5rem;
        font-size: 0.85rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .filter-group .form-control:focus,
    .filter-group .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.15);
    }

    .btn-filter {
        background: var(--primary);
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        font-size: 0.85rem;
        color: white;
        height: 38px;
        white-space: nowrap;
    }

    .btn-filter:hover {
        background: var(--primary-dark);
    }

    .btn-clear {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        font-weight: 500;
        font-size: 0.85rem;
        color: #475569;
        height: 38px;
        white-space: nowrap;
    }

    .btn-clear:hover {
        background: #e2e8f0;
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .filter-form { flex-wrap: wrap; }
        .filter-group { flex: 1 1 calc(25% - 0.5rem); min-width: 140px; }
        .filter-group.chambres { flex: 0 0 100px; }
        .filter-actions { flex: 0 0 100%; justify-content: flex-end; margin-top: 0.5rem; }
    }

    @media (max-width: 576px) {
        .filter-group { flex: 1 1 calc(50% - 0.5rem); }
    }

    /* Cards */
    .property-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    }

    .property-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 40px rgba(30, 64, 175, 0.15);
    }

    .price-big {
        font-size: 1.7rem;
        font-weight: 700;
        color: var(--primary);
    }

    .badge-type {
        background: var(--primary);
        font-weight: 600;
        padding: 0.4em 1em;
        border-radius: 50px;
    }

    .result-count {
        font-weight: 800;
        color: #bfdbfe;
    }
</style>

<!-- Hero -->
<section class="hero-listings py-4">
    <div class="container text-center">
        <h1 class="display-5 fw-bold mb-2">Nos biens à louer</h1>
        <p class="lead text-white-75 mb-0">
            <span id="resultCount" class="result-count">{{ $biens->total() }}</span>
            annonces disponibles en Tunisie
        </p>
    </div>
</section>

<!-- Filtres sur UNE LIGNE -->
<section class="filter-bar">
    <div class="container">
        <form id="filterForm" action="{{ route('biens.search') }}" method="GET" class="filter-form">

            <div class="filter-group" style="flex: 1.5;">
                <label>Rechercher</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Mot-clé...">
            </div>

            <div class="filter-group" style="flex: 1.2;">
            <label>Ville</label>
            <select name="ville" class="form-select">
                <option value="">Toutes les villes</option>
                <option value="Ariana" {{ request('ville') == 'Ariana' ? 'selected' : '' }}>Ariana</option>
                <option value="Béja" {{ request('ville') == 'Béja' ? 'selected' : '' }}>Béja</option>
                <option value="Ben Arous" {{ request('ville') == 'Ben Arous' ? 'selected' : '' }}>Ben Arous</option>
                <option value="Bizerte" {{ request('ville') == 'Bizerte' ? 'selected' : '' }}>Bizerte</option>
                <option value="Gabès" {{ request('ville') == 'Gabès' ? 'selected' : '' }}>Gabès</option>
                <option value="Gafsa" {{ request('ville') == 'Gafsa' ? 'selected' : '' }}>Gafsa</option>
                <option value="Jendouba" {{ request('ville') == 'Jendouba' ? 'selected' : '' }}>Jendouba</option>
                <option value="Kairouan" {{ request('ville') == 'Kairouan' ? 'selected' : '' }}>Kairouan</option>
                <option value="Kasserine" {{ request('ville') == 'Kasserine' ? 'selected' : '' }}>Kasserine</option>
                <option value="Kébili" {{ request('ville') == 'Kébili' ? 'selected' : '' }}>Kébili</option>
                <option value="Le Kef" {{ request('ville') == 'Le Kef' ? 'selected' : '' }}>Le Kef</option>
                <option value="Mahdia" {{ request('ville') == 'Mahdia' ? 'selected' : '' }}>Mahdia</option>
                <option value="La Manouba" {{ request('ville') == 'La Manouba' ? 'selected' : '' }}>La Manouba</option>
                <option value="Médenine" {{ request('ville') == 'Médenine' ? 'selected' : '' }}>Médenine</option>
                <option value="Monastir" {{ request('ville') == 'Monastir' ? 'selected' : '' }}>Monastir</option>
                <option value="Nabeul" {{ request('ville') == 'Nabeul' ? 'selected' : '' }}>Nabeul</option>
                <option value="Sfax" {{ request('ville') == 'Sfax' ? 'selected' : '' }}>Sfax</option>
                <option value="Sidi Bouzid" {{ request('ville') == 'Sidi Bouzid' ? 'selected' : '' }}>Sidi Bouzid</option>
                <option value="Siliana" {{ request('ville') == 'Siliana' ? 'selected' : '' }}>Siliana</option>
                <option value="Sousse" {{ request('ville') == 'Sousse' ? 'selected' : '' }}>Sousse</option>
                <option value="Tataouine" {{ request('ville') == 'Tataouine' ? 'selected' : '' }}>Tataouine</option>
                <option value="Tozeur" {{ request('ville') == 'Tozeur' ? 'selected' : '' }}>Tozeur</option>
                <option value="Tunis" {{ request('ville') == 'Tunis' ? 'selected' : '' }}>Tunis</option>
                <option value="Zaghouan" {{ request('ville') == 'Zaghouan' ? 'selected' : '' }}>Zaghouan</option>
            </select>
        </div>

            <div class="filter-group" style="flex: 0 0 120px;">
                <label>Type</label>
                <select name="type" class="form-select">
                    <option value="">Tous</option>
                    <option value="studio" {{ request('type') == 'studio' ? 'selected' : '' }}>Studio</option>
                    <option value="appartement" {{ request('type') == 'appartement' ? 'selected' : '' }}>Appart</option>
                    <option value="maison" {{ request('type') == 'maison' ? 'selected' : '' }}>Maison</option>
                    <option value="villa" {{ request('type') == 'villa' ? 'selected' : '' }}>Villa</option>
                </select>
            </div>

            <div class="filter-group" style="flex: 0 0 95px;">
                <label>Prix min</label>
                <input type="number" name="prix_min" value="{{ request('prix_min') }}" class="form-control" placeholder="300">
            </div>

            <div class="filter-group" style="flex: 0 0 95px;">
                <label>Prix max</label>
                <input type="number" name="prix_max" value="{{ request('prix_max') }}" class="form-control" placeholder="3500">
            </div>

            <div class="filter-group chambres" style="flex: 0 0 100px;">
                <label>Chambres</label>
                <select name="chambres" class="form-select">
                    <option value="">Toutes</option>
                    <option value="1" {{ request('chambres') == '1' ? 'selected' : '' }}>1+</option>
                    <option value="2" {{ request('chambres') == '2' ? 'selected' : '' }}>2+</option>
                    <option value="3" {{ request('chambres') == '3' ? 'selected' : '' }}>3+</option>
                    <option value="4" {{ request('chambres') == '4' ? 'selected' : '' }}>4+</option>
                </select>
            </div>

            <div class="d-flex gap-2 filter-actions" style="flex: 0 0 auto;">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search me-1"></i> Filtrer
                </button>
                <button type="button" id="clearFilters" class="btn-clear">
                    Effacer
                </button>
            </div>

        </form>
    </div>
</section>

<!-- Liste des biens -->
<section class="py-5 bg-light">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h2 class="h4 mb-0">Biens disponibles</h2>
            @auth
                <a href="{{ route('biens.create') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i> Ajouter un bien
                </a>
            @endauth
        </div>

        @if($biens->count() > 0)

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">

                @foreach($biens as $bien)
                <div class="col">
                    <div class="property-card h-100">

                        <!-- Image -->
                        <div class="position-relative">
                            @if($bien->images && is_array($bien->images) && count($bien->images) > 0 && $bien->images[0])
                                <img src="{{ asset('storage/' . $bien->images[0]) }}" 
                                     alt="{{ $bien->type ?? 'Bien' }}" 
                                     class="w-100" 
                                     style="height: 190px; object-fit: cover;">
                            @else
                                <div class="bg-gradient-light d-flex align-items-center justify-content-center" style="height: 190px;">
                                    <i class="fas fa-home fa-3x text-primary opacity-40"></i>
                                </div>
                            @endif

                            <span class="position-absolute top-0 start-0 m-3 badge badge-type">
                                {{ ucfirst($bien->type ?? '—') }}
                            </span>
                        </div>

                        <div class="p-3 d-flex flex-column">
                            <div class="price-big mb-1">
                                {{ number_format($bien->prix_mensuel ?? 0, 0, ',', ' ') }} 
                                <small class="text-muted fs-6">DT/mois</small>
                            </div>

                            <p class="text-muted mb-2 small">
                                <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                {{ $bien->ville ?? 'Non précisé' }}
                            </p>

                            <h5 class="fw-bold mb-3 small" style="min-height: 2.6em; line-height: 1.35;">
                                {{ $bien->titre ?? $bien->adresse ?? 'Bien sans titre' }}
                            </h5>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between small text-muted mb-3">
                                    <span><i class="fas fa-ruler-combined me-1"></i> {{ $bien->surface ?? '?' }} m²</span>
                                    <span><i class="fas fa-bed me-1"></i> {{ $bien->chambres ?? '?' }} ch.</span>
                                </div>

                                <a href="{{ route('biens.show', $bien) }}" 
                                   class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                                    Voir détails →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-5">
                {{ $biens->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5 my-5">
                <i class="fas fa-home fa-5x text-primary opacity-40 mb-4"></i>
                <h4 class="mb-3">Aucun bien ne correspond à vos critères</h4>
                <p class="text-muted mb-4">Modifiez les filtres ou ajoutez un bien si vous êtes propriétaire.</p>
                <a href="{{ route('biens.index') }}" class="btn btn-outline-primary px-4 py-2">
                    Voir tous les biens
                </a>
            </div>
        @endif
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const countEl = document.getElementById('resultCount');
    const form = document.getElementById('filterForm');
    const clearBtn = document.getElementById('clearFilters');
    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            form.reset();
            form.submit();
        });
    }
    if (countEl) {
        const count = parseInt(countEl.textContent.trim(), 10) || 0;
        if (count <= 5) {
            countEl.classList.add('text-danger');
        }
    }
});
</script>
@endsection