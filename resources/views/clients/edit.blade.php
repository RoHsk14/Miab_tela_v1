@extends('layouts.app')

@section('title', 'Modifier ' . $client->nom . ' ' . $client->prenom)

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier le client</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('clients.update', $client) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom *</label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom', $client->nom) }}" 
                                   class="form-control @error('nom') is-invalid @enderror">
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom *</label>
                            <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $client->prenom) }}" 
                                   class="form-control @error('prenom') is-invalid @enderror">
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $client->telephone) }}" 
                                   class="form-control @error('telephone') is-invalid @enderror">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $client->email) }}" 
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="date_naissance" class="form-label">Date de naissance</label>
                            <input type="date" name="date_naissance" id="date_naissance" value="{{ old('date_naissance', $client->date_naissance?->format('Y-m-d')) }}" 
                                   class="form-control @error('date_naissance') is-invalid @enderror">
                            @error('date_naissance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <textarea name="adresse" id="adresse" rows="3" 
                                      class="form-control @error('adresse') is-invalid @enderror">{{ old('adresse', $client->adresse) }}</textarea>
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
<div class="mb-3">
    <label for="tailleur_id" class="form-label">Tailleur *</label>
    <select name="tailleur_id" id="tailleur_id" class="form-control @error('tailleur_id') is-invalid @enderror">
        <option value="">-- Sélectionner un tailleur --</option>
        @foreach($tailleurs as $tailleur)
            <option value="{{ $tailleur->id }}" 
                {{ old('tailleur_id', $client->tailleur_id) == $tailleur->id ? 'selected' : '' }}>
                {{ $tailleur->nom }}
            </option>
        @endforeach
    </select>
    @error('tailleur_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
