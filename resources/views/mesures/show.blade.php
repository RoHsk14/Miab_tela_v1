@extends('layouts.app')

@section('title', 'Détails de la mesure')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Mesure de {{ $mesure->client->nom ?? '-' }} {{ $mesure->client->prenom ?? '' }}</h1>

    <div class="card shadow p-4 mb-6">
        <p><strong>Client :</strong> {{ $mesure->client->nom ?? '-' }} {{ $mesure->client->prenom ?? '' }}</p>
        <p><strong>Date :</strong> {{ $mesure->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Type :</strong> {{ ucfirst($mesure->type ?? 'Standard') }}</p>
    </div>

    <!-- Mesures du haut -->
    <div class="card shadow p-4 mb-6">
        <h4 class="mb-3">Mesures du haut</h4>
        <div class="row">
            <div class="col-md-4"><strong>Tour de poitrine :</strong> {{ $mesure->tour_poitrine ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Tour de taille :</strong> {{ $mesure->tour_taille ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Tour de hanches :</strong> {{ $mesure->tour_hanches ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Longueur d'épaule :</strong> {{ $mesure->longueur_epaule ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Longueur de bras :</strong> {{ $mesure->longueur_bras ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Tour de bras :</strong> {{ $mesure->tour_bras ?? '--' }} cm</div>
        </div>
    </div>

    <!-- Mesures du bas -->
    <div class="card shadow p-4 mb-6">
        <h4 class="mb-3">Mesures du bas</h4>
        <div class="row">
            <div class="col-md-4"><strong>Longueur pantalon :</strong> {{ $mesure->longueur_pantalon ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Tour de cuisse :</strong> {{ $mesure->tour_cuisse ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Tour de genou :</strong> {{ $mesure->tour_genou ?? '--' }} cm</div>
            <div class="col-md-4"><strong>Tour de cheville :</strong> {{ $mesure->tour_cheville ?? '--' }} cm</div>
        </div>
    </div>

    <!-- Notes -->
    @if($mesure->notes)
    <div class="card shadow p-4 mb-6">
        <h4 class="mb-3">Notes</h4>
        <p>{{ $mesure->notes }}</p>
    </div>
    @endif

    <!-- Actions -->
    <div class="mb-6">
        <a href="{{ route('mesures.edit', $mesure->id) }}" class="btn btn-primary me-2">Modifier</a>
        <form method="POST" action="{{ route('mesures.destroy', $mesure->id) }}" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette mesure ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
        <a href="{{ route('mesures.index') }}" class="btn btn-secondary ms-2">Retour</a>
    </div>
</div>
@endsection
