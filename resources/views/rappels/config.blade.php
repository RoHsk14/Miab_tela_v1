@extends('layouts.app')

@section('title', 'Configuration des Rappels')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-white">
            <h3 class="card-title mb-0">Configuration des Rappels</h3>
            <p class="text-muted mb-0">Configurez vos paramètres de rappels automatiques</p>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('rappels.saveConfig') }}">
                @csrf

                <!-- Délais de rappel -->
                <h5 class="mb-3">Délais de rappel (en jours)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="rappel_essayage" class="form-label">Rappel essayage</label>
                        <input type="number" id="rappel_essayage" name="rappel_essayage"
                               value="{{ old('rappel_essayage', 3) }}" min="1" max="30"
                               class="form-control @error('rappel_essayage') is-invalid @enderror">
                        @error('rappel_essayage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="rappel_livraison" class="form-label">Rappel livraison</label>
                        <input type="number" id="rappel_livraison" name="rappel_livraison"
                               value="{{ old('rappel_livraison', 7) }}" min="1" max="30"
                               class="form-control @error('rappel_livraison') is-invalid @enderror">
                        @error('rappel_livraison')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="rappel_retouche" class="form-label">Rappel retouche</label>
                        <input type="number" id="rappel_retouche" name="rappel_retouche"
                               value="{{ old('rappel_retouche', 5) }}" min="1" max="30"
                               class="form-control @error('rappel_retouche') is-invalid @enderror">
                        @error('rappel_retouche')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Types de notifications -->
                <h5 class="mb-3">Types de notifications</h5>
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" id="notifications_email" name="notifications_email" value="1"
                           {{ old('notifications_email', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="notifications_email">Notifications par email</label>
                </div>
                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="notifications_sms" name="notifications_sms" value="1"
                           {{ old('notifications_sms', false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="notifications_sms">Notifications par SMS</label>
                </div>

                <!-- Informations supplémentaires -->
                <div class="alert alert-info mb-4">
                    <ul class="mb-0">
                        <li>Les rappels sont envoyés automatiquement selon les délais configurés</li>
                        <li>Vous pouvez activer/désactiver les types de notifications</li>
                        <li>Les délais sont calculés à partir de la date de création de la commande</li>
                    </ul>
                </div>

                <!-- Boutons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('rappels.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Sauvegarder la configuration</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
