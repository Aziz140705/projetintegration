@extends('layouts.app')

@section('title', 'Admin - Biens')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Gestion des biens</h1>
        <a href="{{ route('biens.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Ajouter un bien
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Ville</th>
                    <th>Prix</th>
                    <th>Propriétaire</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($biens as $bien)
                    <tr>
                        <td>{{ $bien->id }}</td>
                        <td>{{ ucfirst($bien->type) }}</td>
                        <td>{{ $bien->ville }}</td>
                        <td class="text-primary fw-bold">{{ number_format($bien->prix_mensuel, 0, ',', ' ') }} DT</td>
                        <td>{{ $bien->user->prenom ?? 'Supprimé' }}</td>
                        <td>
                            <a href="{{ route('biens.edit', $bien) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <form action="{{ route('biens.destroy', $bien) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce bien ?')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Aucun bien trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $biens->links() }}
</div>
@endsection