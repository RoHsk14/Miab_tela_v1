@extends('layouts.app')

@section('title', 'Tableau de bord Administrateur')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-1">Tableau de bord Administrateur</h1>
        <p class="text-gray-500">Vue d'ensemble complète de votre atelier de couture</p>
    </div>

    <!-- Statistiques principales -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Clients -->
        <div class="bg-white shadow-md rounded-lg p-5 flex items-center space-x-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-full">
                <i class="fas fa-users fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Clients</p>
                <p class="text-xl font-semibold text-gray-800">{{ $stats['total_clients'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Total Commandes -->
        <div class="bg-white shadow-md rounded-lg p-5 flex items-center space-x-4">
            <div class="p-3 bg-green-50 text-green-600 rounded-full">
                <i class="fas fa-shopping-cart fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Commandes</p>
                <p class="text-xl font-semibold text-gray-800">{{ $stats['total_commandes'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Total Tailleurs -->
        <div class="bg-white shadow-md rounded-lg p-5 flex items-center space-x-4">
            <div class="p-3 bg-yellow-50 text-yellow-600 rounded-full">
                <i class="fas fa-user-tie fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Tailleurs</p>
                <p class="text-xl font-semibold text-gray-800">{{ $stats['total_tailleurs'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Chiffre d'affaires -->
        <div class="bg-white shadow-md rounded-lg p-5 flex items-center space-x-4">
            <div class="p-3 bg-purple-50 text-purple-600 rounded-full">
                <i class="fas fa-coins fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Chiffre d'affaires</p>
                <p class="text-xl font-semibold text-gray-800">{{ number_format($stats['chiffre_affaires'] ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('clients.create') }}" class="block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow transition">
            Nouveau Client
        </a>
        <a href="{{ route('commandes.create') }}" class="block text-center bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg shadow transition">
            Nouvelle Commande
        </a>
        <a href="{{ route('tailleurs.index') }}" class="block text-center bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-3 rounded-lg shadow transition">
            Gérer Tailleurs
        </a>
    </div>

    <!-- Commandes récentes -->
    <div class="bg-white shadow-md rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Commandes Récentes</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($stats['recent_commandes'] ?? [] as $commande)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-800">{{ $commande->client->nom ?? '' }} {{ $commande->client->prenom ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusClasses = [
                                    'en_cours' => 'bg-yellow-100 text-yellow-800',
                                    'terminee' => 'bg-green-100 text-green-800',
                                    'annulee' => 'bg-red-100 text-red-800'
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusClasses[$commande->statut] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($commande->statut) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ number_format($commande->montant ?? 0, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ optional($commande->created_at)->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-400">Aucune commande récente</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
