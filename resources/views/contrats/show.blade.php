@extends('layouts.app')

@section('title', 'Contrat ' . ($contrat->num_contrat ?? 'Détails'))

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="fw-bold mb-0">Contrat {{ $contrat->num_contrat ?? '—' }}</h2>
        
        <!-- Statut -->
        <div>
            @switch($contrat->status ?? 'unknown')
                @case('pending')
                    <span class="badge bg-warning fs-5 px-4 py-2">En attente de confirmation</span>
                    @break
                @case('locataire_validated')
                    <span class="badge bg-info fs-5 px-4 py-2">Locataire a confirmé</span>
                    @break
                @case('proprietaire_accepted')
                    <span class="badge bg-primary fs-5 px-4 py-2">Propriétaire a accepté</span>
                    @break
                @case('approved')
                    <span class="badge bg-primary fs-5 px-4 py-2">Contrat approuvé</span>
                    @break
                @default
                    <span class="badge bg-secondary fs-5 px-4 py-2">{{ ucfirst($contrat->status ?? 'Inconnu') }}</span>
            @endswitch
        </div>
    </div>

    <div class="row g-4">
        <!-- Bloc Informations contrat -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-light fw-semibold">
                    Informations du contrat
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-hashtag me-2 text-muted"></i>Numéro</span>
                            <strong>{{ $contrat->num_contrat ?? '—' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-calendar-alt me-2 text-muted"></i>Début</span>
                            <strong>{{ $contrat->date_deb?->format('d/m/Y') ?? '—' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-calendar-check me-2 text-muted"></i>Fin</span>
                            <strong>{{ $contrat->date_fin?->format('d/m/Y') ?? '—' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-money-bill-wave me-2 text-primary"></i>Prix total</span>
                            <strong class="text-primary fs-5">
                                {{ number_format($contrat->prix ?? 0, 0, ',', ' ') }} DT
                            </strong>
                        </li>
                        @if($contrat->date_deb && $contrat->date_fin)
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="fas fa-clock me-2 text-muted"></i>Durée</span>
                                <strong>{{ $contrat->date_fin->diffInDays($contrat->date_deb) }} jours</strong>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <!-- Locataire -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-light fw-semibold">
                    Locataire
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-user me-2 text-primary"></i>
                            <strong>{{ $contrat->user?->prenom ?? '—' }} {{ $contrat->user?->nom ?? '' }}</strong>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-envelope me-2 text-muted"></i>
                            {{ $contrat->user?->email ?? 'Non renseigné' }}
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-phone me-2 text-muted"></i>
                            {{ $contrat->user?->telephone ?? 'Non renseigné' }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Propriétaire -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-light fw-semibold">
                    Propriétaire
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-user-tie me-2 text-primary"></i>
                            <strong>{{ $contrat->proprietaire?->prenom ?? '—' }} {{ $contrat->proprietaire?->nom ?? '' }}</strong>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-envelope me-2 text-muted"></i>
                            {{ $contrat->proprietaire?->email ?? 'Non renseigné' }}
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-phone me-2 text-muted"></i>
                            {{ $contrat->proprietaire?->telephone ?? 'Non renseigné' }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Détails du bien -->
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light fw-semibold d-flex justify-content-between align-items-center">
                    Bien loué
                    <a href="{{ route('biens.show', $contrat->bienMobil) }}" class="btn btn-sm btn-outline-primary">
                        Voir le bien <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3"><strong>Type :</strong> {{ ucfirst($contrat->bienMobil?->type ?? '—') }}</div>
                        <div class="col-md-3"><strong>Ville :</strong> {{ $contrat->bienMobil?->ville ?? '—' }}</div>
                        <div class="col-md-3"><strong>Adresse :</strong> {{ $contrat->bienMobil?->adresse ?? '—' }}</div>
                        <div class="col-md-3"><strong>Surface :</strong> {{ $contrat->bienMobil?->surface ?? '—' }} m²</div>
                        @if($contrat->bienMobil?->description)
                            <div class="col-12 mt-3">
                                <strong>Description :</strong><br>
                                <p class="text-muted mb-0">{{ $contrat->bienMobil->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Conditions supplémentaires -->
        @if($contrat->conditions)
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-light fw-semibold">
                        Conditions particulières
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ nl2br(e($contrat->conditions)) }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Actions -->
    <div class="mt-5 d-flex flex-wrap gap-3 justify-content-center">
        <!-- Télécharger PDF (quand approuvé) -->
        @if($contrat->status === 'approved')
            <a href="{{ route('contrats.pdf', $contrat) }}" class="btn btn-primary px-4 py-2 rounded-pill">
                <i class="fas fa-file-pdf me-2"></i> Télécharger le contrat PDF
            </a>
        @endif

        <!-- Édition : seulement si statut non finalisé ET (locataire, propriétaire ou admin) -->
        @if($contrat->status !== 'approved' && 
            (auth()->id() === $contrat->user_id || 
            auth()->id() === $contrat->proprietaire_id || 
            auth()->user()->role === 'admin'))
            <a href="{{ route('contrats.edit', $contrat) }}" class="btn btn-outline-warning px-4 py-2 rounded-pill">
                <i class="fas fa-edit me-2"></i> Modifier
            </a>
        @endif

        <!-- Terminer (admin seulement) -->
        @if(auth()->user()?->role === 'admin' && $contrat->status === 'approved')
            <form action="{{ route('contrats.terminate', $contrat) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger px-4 py-2 rounded-pill" onclick="return confirm('Voulez-vous vraiment terminer ce contrat ?')">
                    <i class="fas fa-ban me-2"></i> Terminer le contrat
                </button>
            </form>
        @endif

        <!-- Supprimer (admin seulement) -->
        @if(auth()->user()?->role === 'admin')
            <form action="{{ route('contrats.destroy', $contrat) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger px-4 py-2 rounded-pill" onclick="return confirm('Supprimer définitivement ce contrat ?')">
                    <i class="fas fa-trash me-2"></i> Supprimer
                </button>
            </form>
        @endif

        <a href="{{ route('contrats.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
            <i class="fas fa-arrow-left me-2"></i> Retour à la liste
        </a>
    </div>
</div>
@endsection