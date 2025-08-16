@extends('layouts.app')

@section('title', 'Nouveau Rappel')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Header -->
            <div class="mb-4">
                <h1 class="h3">Nouveau Rappel</h1>
                <p class="text-muted">Créez un nouveau rappel pour un client</p>
            </div>

            <!-- Formulaire -->
            <div class="card shadow-sm p-4">
                <form method="POST" action="{{ route('rappels.store') }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="client_id" class="form-label">Client *</label>
                            <select id="client_id" name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->nom }}</option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="commande_id" class="form-label">Commande</label>
                            <select name="commande_id" id="commande_id" class="form-select @error('commande_id') is-invalid @enderror" required>
                                <option value="">-- Sélectionnez une commande --</option>
                                @foreach($commandes as $commande)
                                    <option value="{{ $commande->id }}" {{ old('commande_id') == $commande->id ? 'selected' : '' }}>
                                        {{ $commande->description }} - {{ $commande->date_commande }}
                                    </option>
                                @endforeach
                            </select>
                            @error('commande_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="type" class="form-label">Type de rappel *</label>
                            <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="">Sélectionner un type</option>
                                <option value="essayage" {{ old('type') == 'essayage' ? 'selected' : '' }}>Essayage</option>
                                <option value="livraison" {{ old('type') == 'livraison' ? 'selected' : '' }}>Livraison</option>
                                <option value="retouche" {{ old('type') == 'retouche' ? 'selected' : '' }}>Retouche</option>
                                <option value="autre" {{ old('type') == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date_rappel" class="form-label">Date et heure du rappel *</label>
                            <input type="datetime-local" id="date_rappel" name="date_rappel" value="{{ old('date_rappel') }}"
                                   class="form-control @error('date_rappel') is-invalid @enderror" required>
                            @error('date_rappel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message personnalisé</label>
                        <textarea id="message" name="message" rows="4"
                                  class="form-control @error('message') is-invalid @enderror"
                                  placeholder="Message personnalisé pour le client...">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Laissez vide pour utiliser le message par défaut</div>
                    </div>

                    <div class="mb-3">
                        <label for="statut" class="form-label">Statut initial</label>
                        <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror">
                            <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="envoye" {{ old('statut') == 'envoye' ? 'selected' : '' }}>Envoyé</option>
                            <option value="lu" {{ old('statut') == 'lu' ? 'selected' : '' }}>Lu</option>
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('rappels.index') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">Créer le rappel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('client_id').addEventListener('change', function () {
    const clientId = this.value;
    const commandeSelect = document.getElementById('commande_id');

    commandeSelect.innerHTML = '<option value="">Chargement...</option>';

    if (clientId) {
        fetch(`/ajax/clients/${clientId}/commandes`)
            .then(response => response.json())
            .then(commandes => {
                commandeSelect.innerHTML = '<option value="">Sélectionner une commande</option>';
                commandes.forEach(cmd => {
                    const option = document.createElement('option');
                    option.value = cmd.id;
                    option.textContent = `Commande #${cmd.id} - ${cmd.description}`;
                    commandeSelect.appendChild(option);
                });
            })
            .catch(() => {
                commandeSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            });
    } else {
        commandeSelect.innerHTML = '<option value="">Sélectionner une commande</option>';
    }
});
</script>
@endsection
