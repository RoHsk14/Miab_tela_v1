@extends('layouts.app')

@section('title', 'Clients - Miab Tela')

@section('content')

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-users me-2"></i>
        Clients
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('clients.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouveau client
            </a>
        </div>
    </div>
</div>

<!-- Filtres et recherche -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Rechercher un client..." id="searchInput">
            <button class="btn btn-outline-secondary" type="button">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('export.clients') }}" class="btn btn-success">
            <i class="fas fa-download me-1"></i>Exporter
        </a>
    </div>
</div>

<!-- Liste des clients -->
<div class="card shadow">
    <div class="card-body">
        @if($clients->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Téléphone</th>
                            <th>Email</th>
                            <th>Tailleur</th>
                            <th>Commandes</th>
                            <th>Dernière mesure</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $client->nom }} {{ $client->prenom }}</strong>
                                        @if($client->date_naissance)
                                            <br><small class="text-muted">
    {{ optional($client->mesures()->latest('date_mesure')->first())->date_mesure 
        ? \Carbon\Carbon::parse($client->mesures()->latest('date_mesure')->first()->date_mesure)->format('d/m/Y') 
        : 'Aucune mesure' }}
</small>

                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="tel:{{ $client->telephone }}" class="text-decoration-none">
                                    {{ $client->telephone }}
                                </a>
                            </td>
                            <td>
                                @if($client->email)
                                    <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                                        {{ $client->email }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($client->tailleur)
                                    <span class="badge bg-info">{{ $client->tailleur->nom }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $client->commandes->count() }}</span>
                            </td>
                            <td>
                                {{-- @if($client->mesures->count() > 0)
                                    <small class="text-muted">
                                        {{ $client->mesures->latest()->first()->date_mesure->format('d/m/Y') }}
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif --}}
                                                            {{-- @if($client->mesures()->exists())
                                <small class="text-muted">
                                    {{ $client->mesures()->latest('date_mesure')->first()->date_mesure->format('d/m/Y') }}
                                </small>
                            @else
                                <span class="text-muted">-</span>
                            @endif --}}

<small class="text-muted">
    {{ optional($client->mesures()->latest('date_mesure')->first())->date_mesure 
        ? \Carbon\Carbon::parse($client->mesures()->latest('date_mesure')->first()->date_mesure)->format('d/m/Y') 
        : 'Aucune mesure' }}
</small>

                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('commandes.show', $client) }}" class="btn btn-sm btn-outline-info" title="Commandes">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                    <a href="{{ route('mesures.show', $client) }}" class="btn btn-sm btn-outline-success" title="Mesures">
                                        <i class="fas fa-ruler"></i>
                                    </a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $clients->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Aucun client trouvé</h4>
                <p class="text-muted">Commencez par ajouter votre premier client.</p>
                <a href="{{ route('clients.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Ajouter un client
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    // Implémentation de la recherche en temps réel
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
@endpush
