@extends('layouts.app')

@section('title', 'Modifier le contrat ' . $contrat->num_contrat)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg rounded-4 p-4 p-md-5">
                <h1 class="h2 fw-bold mb-4 text-center">Modifier le contrat</h1>

                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contrats.update', $contrat) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-medium">Bien immobilier *</label>
                        <select name="bien_id" class="form-select" required>
                            <option value="">Choisir un bien</option>
                            @foreach($biens as $b)
                                <option value="{{ $b->id }}" {{ $b->id == $contrat->bien_id ? 'selected' : '' }}>
                                    {{ ucfirst($b->type) }} - {{ $b->ville }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Date début *</label>
                            <input type="date" name="date_deb" value="{{ old('date_deb', $contrat->date_deb->format('Y-m-d') ) }}" required class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Date fin *</label>
                            <input type="date" name="date_fin" value="{{ old('date_fin', $contrat->date_fin->format('Y-m-d') ) }}" required class="form-control">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Prix mensuel (DT) *</label>
                        <input type="number" name="prix" step="0.01" value="{{ old('prix', $contrat->prix) }}" required class="form-control">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Numéro de contrat *</label>
                        <input type="text" name="num_contrat" value="{{ old('num_contrat', $contrat->num_contrat) }}" required class="form-control">
                    </div>

                    <div class="d-flex gap-3 justify-content-center">
                        <button type="submit" class="btn btn-primary btn-lg px-5">Enregistrer</button>
                        <a href="{{ route('contrats.show', $contrat) }}" class="btn btn-outline-secondary btn-lg px-5">Annuler</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection