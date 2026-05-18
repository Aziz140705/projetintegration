@extends('layouts.app')

@section('title', 'Mes Notifications')

@section('content')
<div class="container py-5">
    <h1 class="display-5 text-center fw-bold mb-5">Mes Notifications</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted">{{ $notifications->where('lu', false)->count() }} non lue(s)</span>
        <div class="d-flex gap-2">
            @if($notifications->where('lu', false)->count() > 0)
                <a href="{{ route('notifications.lireTout') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-check-double me-2"></i>Tout marquer comme lu
                </a>
            @endif
            @if($notifications->count() > 0)
                <form action="{{ route('notifications.supprimerTout') }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer toutes les notifications ?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-trash me-2"></i>Tout supprimer
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="list-group list-group-flush">
            @forelse($notifications as $notif)
                <div class="list-group-item d-flex align-items-start gap-3 py-3 {{ $notif->lu ? 'bg-light opacity-75' : '' }}">
                    <div class="flex-shrink-0 mt-1">
                        @if($notif->type === 'nouvelle_demande')
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                <i class="fas fa-handshake text-primary"></i>
                            </div>
                        @elseif($notif->type === 'demande_acceptee')
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                        @elseif($notif->type === 'validation_admin')
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                <i class="fas fa-user-shield text-warning"></i>
                            </div>
                        @elseif($notif->type === 'contrat_approuve')
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                <i class="fas fa-file-signature text-success"></i>
                            </div>
                        @else
                            <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                <i class="fas fa-bell text-secondary"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="mb-1 {{ $notif->lu ? 'fw-normal' : 'fw-bold' }}">
                                @if($notif->type === 'nouvelle_demande')
                                    Nouvelle demande
                                @elseif($notif->type === 'demande_acceptee')
                                    Demande acceptee
                                @elseif($notif->type === 'validation_admin')
                                    Validation admin requise
                                @elseif($notif->type === 'contrat_approuve')
                                    Contrat approuve
                                @else
                                    Notification
                                @endif
                            </h6>
                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1 text-muted" style="font-size:0.9rem;">{{ $notif->message }}</p>
                        <div class="d-flex gap-2 mt-2">
                            @if($notif->contrat_id)
                                <a href="{{ route('contrats.show', $notif->contrat_id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>Voir le contrat
                                </a>
                            @endif
                            @if(!$notif->lu)
                                <a href="{{ route('notifications.lire', $notif) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-check me-1"></i>Marquer comme lu
                                </a>
                            @endif
                            <form action="{{ route('notifications.destroy', $notif) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette notification ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune notification</h5>
                    <p class="text-muted">Vous n'avez pas encore recu de notifications.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $notifications->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection