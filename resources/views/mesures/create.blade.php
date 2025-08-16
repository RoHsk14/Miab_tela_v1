@extends('layouts.app')

@section('title', 'Nouvelle Mesure')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="mb-4 text-center">
                <h1 class="h3 mb-1">Nouvelle Mesure</h1>
                <p class="text-muted mb-0">Enregistrez les mesures du client avec précision</p>
            </div>

            <!-- Erreurs -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulaire -->
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('mesures.store') }}">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="client_id" class="form-label">Client *</label>
                                <select id="client_id" name="client_id" required class="form-select">
                                    <option value="">Sélectionner un client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                            {{ $client->nom }} {{ $client->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="type" class="form-label">Type de mesure</label>
                                <select id="type" name="type" class="form-select">
                                    <option value="standard" {{ old('type') == 'standard' ? 'selected' : '' }}>Standard</option>
                                    <option value="sur_mesure" {{ old('type') == 'sur_mesure' ? 'selected' : '' }}>Sur mesure</option>
                                    <option value="retouche" {{ old('type') == 'retouche' ? 'selected' : '' }}>Retouche</option>
                                </select>
                            </div>
                        </div>

                        <!-- Mesures du haut -->
                        <h5 class="mt-4">Mesures du haut</h5>
                        <div class="row g-3 mb-3">
                            @foreach(['tour_poitrine', 'tour_taille', 'tour_hanches', 'longueur_epaule', 'longueur_bras', 'tour_bras'] as $field)
                                <div class="col-md-4">
                                    <label for="{{ $field }}" class="form-label">{{ ucwords(str_replace('_', ' ', $field)) }} (cm)</label>
                                    <input type="number" step="0.1" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" class="form-control">
                                </div>
                            @endforeach
                        </div>

                        <!-- Mesures du bas -->
                        <h5 class="mt-4">Mesures du bas</h5>
                        <div class="row g-3 mb-3">
                            @foreach(['longueur_pantalon', 'tour_cuisse', 'tour_genou', 'tour_cheville'] as $field)
                                <div class="col-md-6">
                                    <label for="{{ $field }}" class="form-label">{{ ucwords(str_replace('_', ' ', $field)) }} (cm)</label>
                                    <input type="number" step="0.1" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" class="form-control">
                                </div>
                            @endforeach
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Notes spéciales, préférences...">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('mesures.index') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
