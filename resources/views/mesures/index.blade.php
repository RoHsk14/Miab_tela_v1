@extends('layouts.app')

@section('title', 'Gestion des Mesures')

@section('content')
<div class="container py-5">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-ruler"></i> Gestion des Mesures
            </h1>
            <p class="text-muted mb-0">Gérez facilement les mesures de vos clients</p>
        </div>
        <a href="{{ route('mesures.create') }}" class="btn btn-primary d-inline-flex align-items-center">
            <i class="fas fa-plus-circle me-2"></i> Nouvelle Mesure
        </a>
    </div>

    <!-- Success message -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Recherche & filtre -->
    <div class="card mb-4 p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" id="search" placeholder="🔍 Rechercher par client ou type..." class="form-control">
            </div>
            <div class="col-md-6">
                <select id="client-filter" class="form-select">
                    <option value="">Tous les clients</option>
                    @foreach(\App\Models\Client::all() as $client)
                        <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow mb-4">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mesures as $mesure)
                        <tr>
                            <td>{{ $mesure->client->nom ?? '-' }} {{ $mesure->client->prenom ?? '' }}</td>
                            <td>{{ $mesure->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $mesure->type === 'sur_mesure' ? 'bg-success' : 'bg-primary' }}">
                                    {{ ucfirst($mesure->type ?? 'Standard') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('mesures.show', $mesure) }}" class="text-primary me-2" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('mesures.edit', $mesure) }}" class="text-info me-2" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('mesures.destroy', $mesure) }}" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette mesure ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-1"></i> Aucune mesure disponible.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($mesures->hasPages())
        <div class="d-flex justify-content-center">
            {{ $mesures->links() }}
        </div>
    @endif
</div>

<script>
    // Recherche en temps réel
    document.getElementById('search').addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });
</script>
@endsection
