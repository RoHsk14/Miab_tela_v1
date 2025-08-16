@extends('layouts.app')

@section('title', 'Dashboard Client')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Bienvenue {{ Auth::user()->name }}</h1>

    <div class="row">
        <!-- Commandes -->
        <div class="col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Mes commandes</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $commandesCount ?? 0 }}</div>
                </div>
            </div>
        </div>

        <!-- Rappels -->
        <div class="col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Rappels actifs</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $rappelsCount ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dernières commandes -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Dernières commandes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Date commande</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lastCommandes ?? [] as $cmd)
                                    <tr>
                                        <td>{{ $cmd->id }}</td>
                                        <td>{{ $cmd->date_commande->format('d/m/Y') }}</td>
                                        <td>{{ number_format($cmd->montant, 0, ',', ' ') }} CFA</td>
                                        <td>{{ ucfirst($cmd->statut) }}</td>
                                    </tr>
                                @endforeach
                                @if(empty($lastCommandes))
                                    <tr><td colspan="4" class="text-center">Aucune commande récente</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
