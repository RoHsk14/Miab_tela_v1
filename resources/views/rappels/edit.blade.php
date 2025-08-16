@extends('layouts.app')

@section('title', 'Modifier le Rappel')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Header -->
            <div class="mb-4">
                <h1 class="h3">Modifier le Rappel</h1>
                <p class="text-muted">Modifiez les informations du rappel</p>
            </div>

            <!-- Formulaire -->
            <div class="card shadow-sm p-4">
                <form method="POST" action="{{ route('rappels.update', $rappel->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="client_id" class="form-label">Client *</label>
                            <select id="client_id" name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $rappel->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->nom }} {{ $client->prenom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="type" class="form-label">Type de rappel *</label>
                            <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="essayage" {{ old('type', $rappel->type) == 'essayage' ? 'selected' : '' }}>Essayage</option>
                                <option value="livraison" {{ old('type', $rappel->type) == 'livraison' ? 'selected' : '' }}>Livraison</option>
                                <option value="retouche" {{ old('type', $rappel->type) == 'retouche' ? 'selected' : '' }}>Retouche</option>
                                <option value="autre" {{ old('type', $rappel->type) == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="date_rappel" class="form-label">Date et heure du rappel *</label>
                        <input type="datetime-local" id="date_rappel" name="date_rappel" 
                               value="{{ old('date_rappel', $rappel->date_rappel->format('Y-m-d\TH:i')) }}"
                               class="form-control @error('date_rappel') is-invalid @enderror" required>
                        @error('date_rappel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message personnalisé</label>
                        <textarea id="message" name="message" rows="4"
                                  class="form-control @error('message') is-invalid @enderror"
                                  placeholder="Message personnalisé pour le client...">{{ old('message', $rappel->message) }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Laissez vide pour utiliser le message par défaut</div>
                    </div>

                    <div class="mb-3">
                        <label for="statut" class="form-label">Statut</label>
                        <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror">
                            <option value="en_attente" {{ old('statut', $rappel->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="envoye" {{ old('statut', $rappel->statut) == 'envoye' ? 'selected' : '' }}>Envoyé</option>
                            <option value="lu" {{ old('statut', $rappel->statut) == 'lu' ? 'selected' : '' }}>Lu</option>
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('rappels.index') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
