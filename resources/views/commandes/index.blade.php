@extends('layouts.app')

@section('title', 'Commandes - Miab Tela')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-shopping-cart me-2"></i>
        Commandes
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('commandes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouvelle commande
            </a>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="row mb-4">
    <div class="col-md-3">
        <select class="form-select" id="statusFilter">
            <option value="">Tous les statuts</option>
            <option value="en_cours">En cours</option>
            <option value="terminee">Terminée</option>
            <option value="annulee">Annulée</option>
        </select>
    </div>
    <div class="col-md-3">
        <input type="date" class="form-control" id="dateFilter" placeholder="Filtrer par date">
    </div>
    <div class="col-md-4">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Rechercher..." id="searchInput">
            <button class="btn btn-outline-secondary" type="button">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
    <div class="col-md-2 text-end">
        <a href="{{ route('export.commandes') }}" class="btn btn-success">
            <i class="fas fa-download me-1"></i>Exporter
        </a>
    </div>
</div>

<!-- Liste des commandes -->
<div class="card shadow">
    <div class="card-body">
        @if($commandes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Référence</th>
                            <th>Client</th>
                            <th>Tailleur</th>
                            <th>Description</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Date commande</th>
                            <th>Date livraison</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commandes as $commande)
                        <tr>
                            <td>
                                <strong>#{{ $commande->id }}</strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-user text-white" style="font-size: 12px;"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $commande->client->nom }} {{ $commande->client->prenom }}</strong>
                                        <br><small class="text-muted">{{ $commande->client->telephone }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($commande->tailleur)
                                    <span class="badge bg-info">{{ $commande->tailleur->nom }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                {{ Str::limit($commande->description, 30) }}
                            </td>
                            <td>
                                <strong>{{ number_format($commande->montant, 0, ',', ' ') }} FCFA</strong>
                            </td>
                            <td>
                                @if($commande->statut == 'en_cours')
                                    <span class="badge bg-warning">En cours</span>
                                @elseif($commande->statut == 'terminee')
                                    <span class="badge bg-success">Terminée</span>
                                @else
                                    <span class="badge bg-danger">Annulée</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $commande->date_commande->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <small>{{ $commande->date_livraison->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('commandes.edit', $commande) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('commandes.destroy', $commande) }}" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')">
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
                {{ $commandes->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Aucune commande trouvée</h4>
                <p class="text-muted">Commencez par créer votre première commande.</p>
                <a href="{{ route('commandes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Créer une commande
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Filtres
document.getElementById('statusFilter').addEventListener('change', filterCommandes);
document.getElementById('dateFilter').addEventListener('change', filterCommandes);
document.getElementById('searchInput').addEventListener('keyup', filterCommandes);

function filterCommandes() {
    const statusFilter = document.getElementById('statusFilter').value;
    const dateFilter = document.getElementById('dateFilter').value;
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const status = row.querySelector('td:nth-child(6)').textContent.toLowerCase();
        const date = row.querySelector('td:nth-child(7)').textContent;
        const text = row.textContent.toLowerCase();
        
        let show = true;
        
        if (statusFilter && !status.includes(statusFilter)) show = false;
        if (dateFilter && !date.includes(dateFilter)) show = false;
        if (searchTerm && !text.includes(searchTerm)) show = false;
        
        row.style.display = show ? '' : 'none';
    });
}
</script>
@endpush
