@extends('layouts.app')

@section('title', 'Admin - Contrats')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Gestion des contrats</h1>
        <a href="{{ route('contrats.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Ajouter un contrat
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Numéro</th>
                    <th>Locataire</th>
                    <th>Propriétaire</th>
                    <th>Bien</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contrats as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td><strong>{{ $c->num_contrat }}</strong></td>
                        <td>{{ $c->user->prenom ?? '—' }}</td>
                        <td>{{ $c->proprietaire->prenom ?? '—' }}</td>
                        <td>{{ $c->bienMobil->type ?? '—' }} - {{ $c->bienMobil->ville ?? '—' }}</td>
                        <td class="text-primary fw-bold">{{ number_format($c->prix, 0, ',', ' ') }} DT</td>
                        <td>
                            @if($c->status === 'approved')
                                <span class="badge bg-primary">Approuvé</span>
                            @elseif($c->status === 'pending')
                                <span class="badge bg-warning">En attente</span>
                            @else
                                <span class="badge bg-info">{{ ucfirst($c->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('contrats.edit', $c) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <form action="{{ route('contrats.destroy', $c) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce contrat ?')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Aucun contrat trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $contrats->links() }}
</div>
@endsection