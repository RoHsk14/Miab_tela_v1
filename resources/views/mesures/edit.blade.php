@extends('layouts.app')

@section('title', 'Modifier les Mesures')

@section('content')
<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 900px;">
        <div class="card-header text-center bg-white">
            <h3 class="mb-1">Modifier les Mesures de {{ $mesure->client->nom ?? '-' }} {{ $mesure->client->prenom ?? '' }}</h3>
            <p class="text-muted mb-0">Mettez à jour les mesures du client</p>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('mesures.update', $mesure->id) }}">
                @csrf
                @method('PUT')

                <!-- Informations générales -->
                <h5 class="mb-3">Informations générales</h5>
                <div class="row g-3 mb-4 justify-content-center">
                    <div class="col-md-6">
                        <label for="client_id" class="form-label">Client *</label>
                        <select id="client_id" name="client_id" required class="form-select @error('client_id') is-invalid @enderror">
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id', $mesure->client_id) == $client->id ? 'selected' : '' }}>
                                    {{ $client->nom }} {{ $client->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="type" class="form-label">Type de mesure</label>
                        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="standard" {{ old('type', $mesure->type) == 'standard' ? 'selected' : '' }}>Standard</option>
                            <option value="sur_mesure" {{ old('type', $mesure->type) == 'sur_mesure' ? 'selected' : '' }}>Sur mesure</option>
                            <option value="retouche" {{ old('type', $mesure->type) == 'retouche' ? 'selected' : '' }}>Retouche</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Mesures du haut -->
                <h5 class="mb-3">Mesures du haut</h5>
                <div class="row g-3 mb-4 justify-content-center">
                    @foreach([
                        'tour_poitrine' => 'Tour de poitrine',
                        'tour_taille' => 'Tour de taille',
                        'tour_hanches' => 'Tour de hanches',
                        'longueur_epaule' => 'Longueur d\'épaule',
                        'longueur_bras' => 'Longueur de bras',
                        'tour_bras' => 'Tour de bras'
                    ] as $field => $label)
                        <div class="col-md-4">
                            <label for="{{ $field }}" class="form-label">{{ $label }} (cm)</label>
                            <input type="number" step="0.1" id="{{ $field }}" name="{{ $field }}" 
                                   value="{{ old($field, $mesure->$field) }}" 
                                   class="form-control @error($field) is-invalid @enderror">
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <!-- Mesures du bas -->
                <h5 class="mb-3">Mesures du bas</h5>
                <div class="row g-3 mb-4 justify-content-center">
                    @foreach([
                        'longueur_pantalon' => 'Longueur pantalon',
                        'tour_cuisse' => 'Tour de cuisse',
                        'tour_genou' => 'Tour de genou',
                        'tour_cheville' => 'Tour de cheville'
                    ] as $field => $label)
                        <div class="col-md-4">
                            <label for="{{ $field }}" class="form-label">{{ $label }} (cm)</label>
                            <input type="number" step="0.1" id="{{ $field }}" name="{{ $field }}" 
                                   value="{{ old($field, $mesure->$field) }}" 
                                   class="form-control @error($field) is-invalid @enderror">
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <!-- Notes -->
                <h5 class="mb-3">Notes</h5>
                <div class="mb-4">
                    <textarea id="notes" name="notes" rows="3" 
                              class="form-control @error('notes') is-invalid @enderror"
                              placeholder="Notes spéciales, préférences...">{{ old('notes', $mesure->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('mesures.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
