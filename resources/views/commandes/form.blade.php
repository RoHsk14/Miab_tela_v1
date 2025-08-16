@csrf
<div class="mb-3">
    <label for="client_id" class="form-label">Client</label>
    <select name="client_id" id="client_id" class="form-select" required>
        <option value="">-- Sélectionner --</option>
        @foreach($clients as $client)
            <option value="{{ $client->id }}" {{ old('client_id', $commande->client_id ?? '') == $client->id ? 'selected' : '' }}>
                {{ $client->nom }} {{ $client->prenom }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="tailleur_id" class="form-label">Tailleur</label>
    <select name="tailleur_id" id="tailleur_id" class="form-select">
        <option value="">-- Sélectionner --</option>
        @foreach($tailleurs as $tailleur)
            <option value="{{ $tailleur->id }}" {{ old('tailleur_id', $commande->tailleur_id ?? '') == $tailleur->id ? 'selected' : '' }}>
                {{ $tailleur->nom }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $commande->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="montant" class="form-label">Montant (FCFA)</label>
    <input type="number" name="montant" id="montant" class="form-control" value="{{ old('montant', $commande->montant ?? '') }}">
</div>

<div class="mb-3">
    <label for="statut" class="form-label">Statut</label>
    <select name="statut" id="statut" class="form-select">
        <option value="en_cours" {{ old('statut', $commande->statut ?? '') == 'en_cours' ? 'selected' : '' }}>En cours</option>
        <option value="terminee" {{ old('statut', $commande->statut ?? '') == 'terminee' ? 'selected' : '' }}>Terminée</option>
        <option value="annulee" {{ old('statut', $commande->statut ?? '') == 'annulee' ? 'selected' : '' }}>Annulée</option>
    </select>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="date_commande" class="form-label">Date commande</label>
        <input type="date" name="date_commande" id="date_commande" class="form-control"
               value="{{ old('date_commande', isset($commande->date_commande) ? $commande->date_commande->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="date_livraison" class="form-label">Date livraison</label>
        <input type="date" name="date_livraison" id="date_livraison" class="form-control"
               value="{{ old('date_livraison', isset($commande->date_livraison) ? $commande->date_livraison->format('Y-m-d') : '') }}">
    </div>
</div>

<div class="text-end">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save me-1"></i> Enregistrer
    </button>
</div>
