@extends('layouts.app')

@section('title', 'Modifier le Tailleur')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="mb-4">
                <h1 class="h3 mb-1">Modifier le Tailleur</h1>
                <p class="text-muted mb-0">Modifiez les informations du tailleur</p>
            </div>

            <!-- Formulaire -->
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('tailleurs.update', $tailleur->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom complet *</label>
                                <input type="text" id="nom" name="nom" value="{{ old('nom', $tailleur->nom) }}" required
                                       class="form-control">
                                @error('nom')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $tailleur->email) }}" required
                                       class="form-control">
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $tailleur->telephone) }}"
                                       class="form-control">
                                @error('telephone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Laissez vide pour conserver l'actuel">
                                <small class="text-muted">Laissez vide pour conserver le mot de passe actuel</small>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="adresse" class="form-label">Adresse</label>
                                <textarea id="adresse" name="adresse" rows="3" class="form-control"
                                          placeholder="Adresse complète du tailleur">{{ old('adresse', $tailleur->adresse) }}</textarea>
                                @error('adresse')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('tailleurs.index') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
