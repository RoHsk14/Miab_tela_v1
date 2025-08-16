@extends('layouts.app')

@section('title', $client->nom . ' ' . $client->prenom . ' - Miab Tela')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-user me-2"></i>
        {{ $client->nom }} {{ $client->prenom }}
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>Modifier
            </a>
            <a href="{{ route('commandes.create', ['client_id' => $client->id]) }}" class="btn btn-success">
                <i class="fas fa-plus me-1"></i>Nouvelle commande
            </a>
            <a href="{{ route('mesures.create', ['client_id' => $client->id]) }}" class="btn btn-info">
                <i class="fas fa-ruler me-1"></i>Nouvelle mesure
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Informations du client -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    Informations personnelles
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-user fa-2x text-white"></i>
                    </div>
                    <h4>{{ $client->nom }} {{ $client->prenom }}</h4>
                    @if($client->tailleur)
                        <span class="badge bg-info">{{ $client->tailleur->nom }}</span>
                    @endif
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <strong><i class="fas fa-phone me-2"></i>Téléphone:</strong>
                        <br>
                        <a href="tel:{{ $client->telephone }}" class="text-decoration-none">
                            {{ $client->telephone }}
                        </a>
                    </div>
                </div>

                @if($client->email)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong><i class="fas fa-envelope me-2"></i>Email:</strong>
                        <br>
                        <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                            {{ $client->email }}
                        </a>
                    </div>
                </div>
                @endif

                @if($client->date_naissance)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong><i class="fas fa-calendar me-2"></i>Date de naissance:</strong>
                        <br>
                        {{ $client->date_naissance->format('d/m/Y') }}
                        <small class="text-muted">({{ $client->date_naissance->age }} ans)</small>
                    </div>
                </div>
                @endif

                @if($client->adresse)
                <div class="row mb-3">
                    <div class="col-12">
                        <strong><i class="fas fa-map-marker-alt me-2"></i>Adresse:</strong>
                        <br>
                        {{ $client->adresse }}
                    </div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-12">
                        <strong><i class="fas fa-calendar-plus me-2"></i>Client depuis:</strong>
                        <br>
                        {{ $client->created_at->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques rapides -->
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Statistiques
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">{{ $client->commandes->count() }}</h4>
                            <small class="text-muted">Commandes</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ $client->mesures->count() }}</h4>
                        <small class="text-muted">Mesures</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Commandes et mesures -->
    <div class="col-lg-8">
        <!-- Onglets -->
        <ul class="nav nav-tabs" id="clientTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="commandes-tab" data-bs-toggle="tab" data-bs-target="#commandes" type="button" role="tab">
                    <i class="fas fa-shopping-cart me-1"></i>Commandes ({{ $client->commandes->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="mesures-tab" data-bs-toggle="tab" data-bs-target="#mesures" type="button" role="tab">
                    <i class="fas fa-ruler me-1"></i>Mesures ({{ $client->mesures->count() }})
                </button>
            </li>
        </ul>

        <div class="tab-content" id="clientTabsContent">
            <!-- Onglet Commandes -->
            <div class="tab-pane fade show active" id="commandes" role="tabpanel">
                <div class="card shadow">
                    <div class="card-body">
                        @if($client->commandes->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Référence</th>
                                            <th>Description</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                            <th>Date commande</th>
                                            <th>Date livraison</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($client->commandes as $commande)
                                        <tr>
                                            <td><strong>#{{ $commande->id }}</strong></td>
                                            <td>{{ Str::limit($commande->description, 30) }}</td>
                                            <td><strong>{{ number_format($commande->montant, 0, ',', ' ') }} FCFA</strong></td>
                                            <td>
                                                @if($commande->statut == 'en_cours')
                                                    <span class="badge bg-warning">En cours</span>
                                                @elseif($commande->statut == 'terminee')
                                                    <span class="badge bg-success">Terminée</span>
                                                @else
                                                    <span class="badge bg-danger">Annulée</span>
                                                @endif
                                            </td>
                                            <td><small>{{ $commande->date_commande->format('d/m/Y') }}</small></td>
                                            <td><small>{{ $commande->date_livraison->format('d/m/Y') }}</small></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('commandes.edit', $commande) }}" class="btn btn-sm btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucune commande</h5>
                                <p class="text-muted">Ce client n'a pas encore de commandes.</p>
                                <a href="{{ route('commandes.create', ['client_id' => $client->id]) }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Créer une commande
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Onglet Mesures -->
            <div class="tab-pane fade" id="mesures" role="tabpanel">
                <div class="card shadow">
                    <div class="card-body">
                        @if($client->mesures->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Tour poitrine</th>
                                            <th>Tour taille</th>
                                            <th>Tour hanches</th>
                                            <th>Longueur</th>
                                            <th>Épaules</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($client->mesures as $mesure)
                                        <tr>
                                            <td><strong>{{ $mesure->date_mesure->format('d/m/Y') }}</strong></td>
                                            <td>{{ $mesure->tour_poitrine }} cm</td>
                                            <td>{{ $mesure->tour_taille }} cm</td>
                                            <td>{{ $mesure->tour_hanches }} cm</td>
                                            <td>{{ $mesure->longueur }} cm</td>
                                            <td>{{ $mesure->epaules }} cm</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('mesures.show', $mesure) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('mesures.edit', $mesure) }}" class="btn btn-sm btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-ruler fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucune mesure</h5>
                                <p class="text-muted">Ce client n'a pas encore de mesures enregistrées.</p>
                                <a href="{{ route('mesures.create', ['client_id' => $client->id]) }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Ajouter une mesure
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
