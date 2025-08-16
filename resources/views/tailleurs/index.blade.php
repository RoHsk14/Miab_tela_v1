@extends('layouts.app')

@section('title', 'Gestion des Tailleurs')

@section('content')
<div class="container mx-auto px-4 mb-5 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-900">Gestion des Tailleurs</h1>
       
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filtres -->
    <div class="flex flex-col md:flex-row gap-4 mb-4">
        <input type="text" id="search" placeholder="Rechercher un tailleur..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        <select id="status-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="">Tous les statuts</option>
            <option value="actif">Actif</option>
            <option value="inactif">Inactif</option>
        </select>
    </div>

    <!-- Table compacte -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Adresse</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clients</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="tailleurs-table">
                @forelse($tailleurs as $tailleur)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 whitespace-nowrap font-medium text-gray-900">{{ $tailleur->nom }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-500">{{ $tailleur->email ?? '-' }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-500">{{ $tailleur->telephone ?? '-' }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-500">{{ $tailleur->adresse ?? '-' }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-900">{{ $tailleur->clients_count ?? 0 }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $tailleur->statut === 'actif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($tailleur->statut ?? 'Inconnu') }}
                        </span>
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap flex gap-2">
                        <a href="{{ route('tailleurs.edit', $tailleur->id) }}" class="text-indigo-600 hover:text-indigo-900">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('tailleurs.destroy', $tailleur->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce tailleur ?')" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-user-tie fa-2x mb-2"></i>
                        <div>Aucun tailleur trouvé</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
    </div>
   
    @if($tailleurs->hasPages())
        <div class="mt-4">
            {{ $tailleurs->links() }}
        </div>
    @endif
</div>
  <a href="{{ route('tailleurs.create') }}" class="bg-primary hover:bg-blue-700 text-white font-medium py-2 px-4 text-end rounded-5 transition">
            Nouveau Tailleur
        </a>
<script>
// Recherche rapide
document.getElementById('search').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('#tailleurs-table tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
});

// Filtrage par statut
document.getElementById('status-filter').addEventListener('change', function() {
    const status = this.value.toLowerCase();
    document.querySelectorAll('#tailleurs-table tr').forEach(row => {
        if (!status) {
            row.style.display = '';
        } else {
            const rowStatus = row.querySelector('span')?.textContent.toLowerCase() || '';
            row.style.display = rowStatus === status ? '' : 'none';
        }
    });
});
</script>
@endsection
