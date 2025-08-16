@extends('layouts.app')

@section('title', 'Nouvelle commande')

@section('content')
<div class="container py-4">
    <h1 class="mb-4"><i class="fas fa-plus me-2"></i>Nouvelle commande</h1>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('commandes.store') }}" method="POST">
                @include('commandes.form', ['commande' => null])
            </form>
        </div>
    </div>
</div>
@endsection
