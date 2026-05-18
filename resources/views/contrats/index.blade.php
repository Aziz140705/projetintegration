@extends('layouts.app')

@section('title', 'Mes Contrats')

@section('content')
<div class="container py-5">
    <h1 class="display-5 text-center fw-bold mb-5">Mes Contrats</h1>

    <!-- Messages flash -->
    @if(session('success'))
        <div class="alert alert-primary alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Bouton création (admin) -->
    @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="text-center mb-4">
            <a href="{{ route('contrats.create') }}" class="btn btn-primary btn-lg">
                + Créer un contrat
            </a>
        </div>
    @endif

    <!-- Contrats -->
    <div class="row g-4">
        @forelse($contrats as $contrat)
            <div class="col-12">
                <div class="card shadow-sm border rounded-3 p-4 position-relative">
                    
                    <!-- Badge statut -->
                    <span class="position-absolute top-0 end-0 m-3 px-3 py-1 rounded-pill
                        @switch($contrat->status)
                            @case('pending') bg-warning text-dark @break
                            @case('locataire_validated') bg-info text-white @break
                            @case('proprietaire_accepted') bg-primary text-white @break
                            @case('approved') bg-primary text-white @break
                            @default bg-secondary text-white
                        @endswitch
                    ">
                        @switch($contrat->status)
                            @case('pending') <span class="badge bg-warning" >En attente confirmation</span> @break
                            @case('locataire_validated') <span class="badge bg-info" >Locataire validé</span> @break
                            @case('proprietaire_accepted') <span class="badge bg-primary" >Propriétaire accepté</span> @break
                            @case('approved') <span class="badge bg-primary" >Approuvé</span> @break
                            @default <span class="badge bg-secondary" >Inconnu</span>
                        @endswitch
                    </span>

                    <!-- Info contrat -->
                    <h5 class="card-title mb-2">Contrat #{{ $contrat->num_contrat }}</h5>
                    <p class="mb-2"><strong>Bien :</strong> {{ $contrat->bienMobil->type ?? 'N/A' }} - {{ $contrat->bienMobil->ville ?? 'N/A' }}</p>

                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Locataire :</strong> {{ $contrat->user->prenom ?? 'N/A' }} {{ $contrat->user->nom ?? '' }}</div>
                        <div class="col-md-3"><strong>Propriétaire :</strong> 
                            @if(auth()->id() === $contrat->proprietaire_id)
                                Vous
                            @else
                                {{ $contrat->proprietaire->prenom ?? 'N/A' }} {{ $contrat->proprietaire->nom ?? '' }}
                            @endif
                        </div>
                        <div class="col-md-2"><strong>Début :</strong> {{ $contrat->date_deb?->format('d/m/Y') ?? 'N/A' }}</div>
                        <div class="col-md-2"><strong>Fin :</strong> {{ $contrat->date_fin?->format('d/m/Y') ?? 'N/A' }}</div>
                        <div class="col-md-2 text-primary fw-bold"><strong>Prix :</strong> {{ number_format($contrat->prix, 0, ',', ' ') }} DT</div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('contrats.show', $contrat) }}" class="btn btn-outline-primary">Voir</a>

                        <!-- Locataire : Confirmer -->
                        @if(auth()->id() === $contrat->user_id && $contrat->status === 'pending')
                            <form action="{{ route('contrats.confirm_locataire', $contrat) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">Confirmer</button>
                            </form>
                        @endif

                        <!-- Locataire : Annuler -->
                        @if(auth()->id() === $contrat->user_id && in_array($contrat->status, ['pending', 'locataire_validated']))
                            <form action="{{ route('contrats.destroy', $contrat) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Annuler</button>
                            </form>
                        @endif

                        <!-- Propriétaire : Accepter -->
                        @if(auth()->id() === $contrat->proprietaire_id && $contrat->status === 'locataire_validated')
                            <form action="{{ route('contrats.accept_owner', $contrat) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">Accepter</button>
                            </form>
                        @endif

                        <!-- Admin : Valider -->
                        @if(auth()->user()->role === 'admin' && $contrat->status === 'proprietaire_accepted')
                            <form action="{{ route('contrats.finalize_admin', $contrat) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">Valider</button>
                            </form>
                        @endif
                        <!-- Édition -->
                        @if($contrat->status !== 'approved' && 
                            (auth()->id() === $contrat->user_id || 
                            auth()->user()->role === 'admin'))
                            <a href="{{ route('contrats.edit', $contrat) }}" class="btn btn-warning">Éditer</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center">
                    Aucun contrat trouvé
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $contrats->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection