@extends('layouts.app')

@section('title', 'Gestion des Rappels')

@section('content')
<div class="container my-5">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Gestion des Rappels</h1>
            <p class="text-muted mb-0">Gérez facilement les rappels et notifications de vos clients</p>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-2 flex-wrap">
            <a href="{{ route('rappels.create') }}" class="btn btn-primary d-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i> Nouveau Rappel
            </a>
            <a href="{{ route('rappels.config') }}" class="btn btn-success d-flex align-items-center gap-1">
                <i class="bi bi-gear-fill"></i> Configuration
            </a>
        </div>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filtres -->
    <div class="card mb-4 p-3">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" id="search" class="form-control" placeholder="Rechercher par client...">
            </div>
            <div class="col-md-4">
                <select id="type-filter" class="form-select">
                    <option value="">Tous les types</option>
                    <option value="essayage">Essayage</option>
                    <option value="livraison">Livraison</option>
                    <option value="retouche">Retouche</option>
                </select>
            </div>
            <div class="col-md-4">
                <select id="status-filter" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente">En attente</option>
                    <option value="envoye">Envoyé</option>
                    <option value="lu">Lu</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tableau -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rappels as $rappel)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center" style="width: 35px; height: 35px;">
                                        {{ optional($rappel->client)->nom ? substr($rappel->client->nom, 0, 1) : '?' }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $rappel->client->nom ?? 'Client inconnu' }} {{ $rappel->client->prenom ?? '' }}</div>
                                        <div class="text-muted small">{{ $rappel->client->telephone ?? 'Pas de téléphone' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $typeClasses = [
                                        'essayage' => 'bg-primary text-white',
                                        'livraison' => 'bg-success text-white',
                                        'retouche' => 'bg-warning text-dark',
                                    ];
                                @endphp
                                <span class="badge {{ $typeClasses[$rappel->type] ?? 'bg-secondary' }}">
                                    {{ ucfirst($rappel->type) }}
                                </span>
                            </td>
                            <td>
                                {{ $rappel->date_rappel->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'en_attente' => 'bg-warning text-dark',
                                        'envoye' => 'bg-primary text-white',
                                        'lu' => 'bg-success text-white',
                                    ];
                                @endphp
                                <span class="badge {{ $statusClasses[$rappel->statut] ?? 'bg-secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $rappel->statut)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('rappels.show', $rappel->id) }}" class="btn btn-sm btn-outline-primary" title="Voir"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('rappels.edit', $rappel->id) }}" class="btn btn-sm btn-outline-secondary" title="Éditer"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('rappels.destroy', $rappel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce rappel ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Aucun rappel trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($rappels->hasPages())
            <div class="card-footer d-flex justify-content-end">
                {{ $rappels->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
