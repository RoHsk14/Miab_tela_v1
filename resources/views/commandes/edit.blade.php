@extends('layouts.app')

@section('title', 'Modifier commande - Miab Tela')

@section('content')
<div class="container py-4">
    <h1 class="mb-4"><i class="fas fa-edit me-2"></i>Modifier la commande #{{ $commande->id }}</h1>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('commandes.update', $commande) }}" method="POST">
                @csrf
                @method('PUT')
                @include('commandes.form', ['commande' => $commande])
            </form>
        </div>
    </div>
    <div class="mt-3">
        <a href="{{ route('commandes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>
@endsection
