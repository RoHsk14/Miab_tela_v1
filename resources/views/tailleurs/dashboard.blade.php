@extends('layouts.app')

@section('title', 'Dashboard Tailleur')

@section('content')
<h2>Bienvenue Tailleur</h2>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Commandes en cours</h5>
                <p class="card-text">{{ $commandesEnCours ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-secondary mb-3">
            <div class="card-body">
                <h5 class="card-title">Rappels à traiter</h5>
                <p class="card-text">{{ $rappelsPending ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
