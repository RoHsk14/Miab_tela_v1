@extends('layouts.app')

@section('title', 'Détails commande')

@section('content')
<div class="container py-4">
    <h1 class="mb-4"><i class="fas fa-eye me-2"></i>Commande #{{ $commande->id }}</h1>

    <div class="card shadow">
        <div class="card-body">
            <p><strong>Client :</strong> {{ $commande->client->nom }} {{ $commande->client->prenom }}</p>
            <p><strong>Tailleur :</strong> {{ $commande->tailleur->nom ?? '-' }}</p>
            <p><strong>Description :</strong> {{ $commande->description }}</p>
            <p><strong>Montant :</strong> {{ number_format($commande->montant, 0, ',', ' ') }} FCFA</p>
            <p><strong>Statut :</strong> {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}</p>
            <p><strong>Date commande :</strong> {{ $commande->date_commande->format('d/m/Y') }}</p>
            <p><strong>Date livraison :</strong> {{ $commande->date_livraison->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('commandes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>
@endsection
