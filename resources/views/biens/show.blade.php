@extends('layouts.app')

@section('title', $bien->type . ' à ' . $bien->ville)

@section('content')

<div class="container py-5">
    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ route('biens.index') }}" class="text-muted text-decoration-none">Biens</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ ucfirst($bien->type) }} à {{ $bien->ville }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Colonne principale (photos + description) -->
        <div class="col-lg-8">
            <!-- Galerie photos -->
            <div class="card border-0 shadow rounded-4 overflow-hidden mb-5">
                @if($bien->images && is_array($bien->images) && count($bien->images) > 0)
                    <div id="bienCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($bien->images as $key => $image)
                                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $image) }}" class="d-block w-100" alt="{{ $bien->type }}" style="height: 500px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                        @if(count($bien->images) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#bienCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Précédent</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#bienCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Suivant</span>
                            </button>
                        @endif
                    </div>
                @else
                    <div class="bg-light text-center py-5">
                        <i class="fas fa-image fa-5x text-muted mb-3"></i>
                        <p class="text-muted fs-5">Aucune photo disponible</p>
                    </div>
                @endif
            </div>

            <!-- Description -->
            <div class="card border-0 shadow rounded-4 p-4 p-md-5">
                <h2 class="h3 fw-bold mb-4">{{ ucfirst($bien->type) }} à {{ $bien->ville }}</h2>

                <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="text-center p-4 bg-light rounded-3">
                    <div class="fs-1 fw-bold text-primary">{{ number_format($bien->prix_mensuel, 0, ',', ' ') }}</div>
                    <div class="text-muted">DT / mois</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-4 bg-light rounded-3">
                    <div class="fs-1 fw-bold text-primary">{{ $bien->surface }}</div>
                    <div class="text-muted">m²</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-4 bg-light rounded-3">
                                <div class="fs-1 fw-bold text-primary">{{ $bien->chambres }}</div> <!-- ← AJOUTÉ -->
                                <div class="text-muted">Chambre(s)</div>
                            </div>
                        </div>
                <div class="col-md-3">
                    <div class="text-center p-4 bg-light rounded-3">
                        <div class="fs-1 fw-bold text-primary">{{ ucfirst($bien->type) }}</div>
                        <div class="text-muted">Type</div>
                    </div>
                </div>
            </div>
            
            <h3 class="h5 fw-bold mb-3">Description</h3>
                <p class="text-gray-700 lh-lg mb-4">
                    {{ $bien->description ?? 'Aucune description disponible pour ce bien.' }}
                </p>

                <hr class="my-5">

                <div class="row text-muted small">
                    <div class="col-md-6 mb-3">
                        <strong>Ville :</strong> {{ $bien->ville }}
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Adresse :</strong> {{ $bien->adresse ?? 'Non précisée' }}
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Publié le :</strong> {{ $bien->created_at->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar (prix + actions) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow rounded-4 p-4 sticky-top" style="top: 90px;">
                <h3 class="h4 fw-bold mb-4 text-center">Prix</h3>
                <div class="text-center mb-4">
                    <div class="display-5 fw-bold text-primary">
                        {{ number_format($bien->prix_mensuel, 0, ',', ' ') }} DT
                    </div>
                    <div class="text-muted">par mois</div>
                </div>

                <div class="d-grid gap-3">
                    @if(auth()->check())
                        @if(auth()->user()->id === $bien->user_id)
                            <div class="alert alert-info mb-0 text-center">
                                Vous êtes propriétaire de ce bien
                            </div>
                        @else
                            <!-- Statut actuel -->
                            @if($contrat)
                                <div class="alert alert-light text-center mb-3">
                                    Statut : <strong>
                                        @switch($contrat->status)
                                            @case('pending')
                                                En attente de votre confirmation
                                                @break
                                            @case('locataire_validated')
                                                En attente du propriétaire
                                                @break
                                            @case('proprietaire_accepted')
                                                En attente de l'admin
                                                @break
                                            @case('approved')
                                                Contrat approuvé
                                                @break
                                            @default
                                                {{ ucfirst($contrat->status) }}
                                        @endswitch
                                    </strong>
                                </div>
                            @endif

                            <!-- Boutons selon statut -->
                            @if(!$contrat || $contrat->status === 'rejected')
                                <a href="{{ route('contrats.create', ['bien_id' => $bien->id]) }}" class="btn btn-primary btn-lg rounded-pill w-100">
                                    <i class="fas fa-handshake me-2"></i> Demander la location
                                </a>
                            @endif

                            <!-- Locataire : Confirmer + Annuler -->
                            @if($contrat && $contrat->status === 'pending' && auth()->id() === $contrat->user_id)
                                <form action="{{ route('contrats.confirm_locataire', $contrat) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100">
                                        Confirmer ma demande
                                    </button>
                                </form>

                                <form action="{{ route('contrats.destroy', $contrat) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-lg rounded-pill w-100" onclick="return confirm('Annuler cette demande ?')">
                                        Annuler la demande
                                    </button>
                                </form>
                            @endif

                            <!-- Message après confirmation -->
                            @if($contrat && $contrat->status === 'locataire_validated' && auth()->id() === $contrat->user_id)
                                <div class="alert alert-info text-center mb-0">
                                    Vous avez confirmé votre demande. En attente du propriétaire.
                                </div>
                            @endif

                            <!-- Propriétaire : Accepter -->
                            @if($contrat && $contrat->status === 'locataire_validated' && auth()->id() === $contrat->proprietaire_id)
                                <form action="{{ route('contrats.accept_owner', $contrat) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100">
                                        Accepter l'offre
                                    </button>
                                </form>
                            @endif

                            <!-- Admin : Valider -->
                            @if($contrat && $contrat->status === 'proprietaire_accepted' && auth()->user()->role === 'admin')
                                <form action="{{ route('contrats.finalize_admin', $contrat) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100">
                                        Valider et finaliser
                                    </button>
                                </form>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg rounded-pill w-100">
                            <i class="fas fa-sign-in-alt me-2"></i> Se connecter pour réserver
                        </a>
                    @endif

                    <!-- Actions édition/suppression -->
                    @if(auth()->check() && (auth()->user()->id === $bien->user_id || auth()->user()->role === 'admin'))
                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('biens.edit', $bien) }}" class="btn btn-outline-warning flex-fill rounded-pill">
                                <i class="fas fa-edit me-2"></i> Éditer
                            </a>
                            <form action="{{ route('biens.destroy', $bien) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100 rounded-pill" onclick="return confirm('Confirmer la suppression ?')">
                                    <i class="fas fa-trash me-2"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const confirmForm = document.querySelector('form[action*="confirm_locataire"]');
        if (confirmForm) {
            confirmForm.addEventListener('submit', function (e) {
                const btn = this.querySelector('button');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Confirmation...';
            });
        }
    });
</script>
@endsection