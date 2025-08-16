@extends('layouts.app')

@section('title', 'Détail du Rappel')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3">Détail du Rappel</h1>
                    <p class="text-muted">Informations complètes sur le rappel</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('rappels.edit', $rappel->id) }}" class="btn btn-primary">Modifier</a>
                    <a href="{{ route('rappels.index') }}" class="btn btn-secondary">Retour</a>
                </div>
            </div>

            <!-- Card -->
            <div class="card shadow-sm">
                
                <!-- Informations générales -->
                <div class="card-header bg-light">
                    Informations générales
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <strong>Client</strong><br>
                            {{ $rappel->client->nom ?? '-' }} {{ $rappel->client->prenom ?? '' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Type de rappel</strong><br>
                            @php
                                $typeClasses = [
                                    'essayage' => 'badge bg-primary',
                                    'livraison' => 'badge bg-success',
                                    'retouche' => 'badge bg-warning text-dark',
                                ];
                            @endphp
                            <span class="{{ $typeClasses[$rappel->type] ?? 'badge bg-secondary' }}">
                                {{ ucfirst($rappel->type) }}
                            </span>
                        </div>
                        <div class="col-md-4">
                            <strong>Statut</strong><br>
                            @php
                                $statusClasses = [
                                    'en_attente' => 'badge bg-warning text-dark',
                                    'envoye' => 'badge bg-primary',
                                    'lu' => 'badge bg-success',
                                ];
                            @endphp
                            <span class="{{ $statusClasses[$rappel->statut] ?? 'badge bg-secondary' }}">
                                {{ ucfirst(str_replace('_', ' ', $rappel->statut)) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Détails du rappel -->
                <div class="card-header bg-light">
                    Détails du rappel
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <strong>Date et heure du rappel</strong><br>
                            {{ $rappel->date_rappel->format('d/m/Y H:i') }}
                        </div>
                        <div class="col-md-6">
                            <strong>Date de création</strong><br>
                            {{ $rappel->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>

                <!-- Message personnalisé -->
                @if($rappel->message)
                    <div class="card-header bg-light">
                        Message personnalisé
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            {{ $rappel->message }}
                        </div>
                    </div>
                @endif

                <!-- Informations du client -->
                <div class="card-header bg-light">
                    Informations du client
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <strong>Nom complet</strong><br>
                            {{ $rappel->client->nom ?? '-' }} {{ $rappel->client->prenom ?? '' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Téléphone</strong><br>
                            {{ $rappel->client->telephone ?? 'Non renseigné' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Email</strong><br>
                            {{ $rappel->client->email ?? 'Non renseigné' }}
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted">Dernière modification : {{ $rappel->updated_at->format('d/m/Y H:i') }}</small>
                    <div class="d-flex gap-2">
                        <a href="{{ route('rappels.edit', $rappel->id) }}" class="btn btn-primary">Modifier</a>
                        <form method="POST" action="{{ route('rappels.destroy', $rappel->id) }}" onsubmit="return confirm('Êtes-vous sûr ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
