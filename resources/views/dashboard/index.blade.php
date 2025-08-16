@extends('layouts.app')

@section('title', 'Tableau de bord - Miab Tela')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-tachometer-alt me-2"></i>
        Tableau de bord
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-download me-1"></i>Exporter
            </button>
        </div>
    </div>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            Total Clients
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_clients'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            Total Commandes
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_commandes'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            En Cours
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['commandes_en_cours'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2 stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                            Terminées
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['commandes_terminees'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contenu principal -->
<div class="row">
    <!-- Commandes récentes -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Commandes récentes
                </h6>
                <a href="{{ route('commandes.index') }}" class="btn btn-sm btn-primary">
                    Voir tout
                </a>
            </div>
            <div class="card-body">
                @if($stats['recent_commandes']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['recent_commandes'] as $commande)
                                <tr>
                                    <td>
                                        <strong>{{ $commande->client->nom }} {{ $commande->client->prenom }}</strong>
                                    </td>
                                    <td>{{ Str::limit($commande->description, 30) }}</td>
                                    <td>
                                        @if($commande->statut == 'en_cours')
                                            <span class="badge bg-warning">En cours</span>
                                        @elseif($commande->statut == 'terminee')
                                            <span class="badge bg-success">Terminée</span>
                                        @else
                                            <span class="badge bg-danger">Annulée</span>
                                        @endif
                                    </td>
                                    <td>{{ $commande->date_commande->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucune commande récente</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Clients récents -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users me-2"></i>
                    Clients récents
                </h6>
                <a href="{{ route('clients.index') }}" class="btn btn-sm btn-primary">
                    Voir tout
                </a>
            </div>
            <div class="card-body">
                @if($stats['recent_clients']->count() > 0)
                    @foreach($stats['recent_clients'] as $client)
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0">{{ $client->nom }} {{ $client->prenom }}</h6>
                            <small class="text-muted">{{ $client->telephone }}</small>
                        </div>
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucun client récent</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt me-2"></i>
                    Actions rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('clients.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus me-2"></i>
                            Nouveau client
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('commandes.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i>
                            Nouvelle commande
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('mesures.create') }}" class="btn btn-info w-100">
                            <i class="fas fa-ruler me-2"></i>
                            Nouvelle mesure
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('rappels.index') }}" class="btn btn-warning w-100">
                            <i class="fas fa-bell me-2"></i>
                            Voir rappels
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
