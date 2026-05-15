@extends('layouts.app')

@section('title', 'Rattacher un tarif à une classe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Rattacher un tarif à une classe</h1>
    <a href="{{ route('tarif-classe.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('tarif-classe.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="id_classe" class="form-label">Classe <span class="text-danger">*</span></label>
                <select class="form-select @error('id_classe') is-invalid @enderror" 
                        id="id_classe" 
                        name="id_classe" 
                        required>
                    <option value="">Sélectionnez une classe</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id_classe }}" {{ old('id_classe') == $classe->id_classe ? 'selected' : '' }}>
                            {{ $classe->nom_classe }} ({{ $classe->code_classe }}) - 
                            {{ $classe->filiere->nom_filiere ?? 'N/A' }} - 
                            {{ $classe->sousNiveau->nom_sousNiveau ?? 'N/A' }}
                            @if($classe->tarifActif->first())
                                (Tarif actuel: {{ number_format($classe->tarifActif->first()->inscription ?? 0, 0, ',', ' ') }} FCFA)
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('id_classe')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="id_tarif" class="form-label">Tarif <span class="text-danger">*</span></label>
                <select class="form-select @error('id_tarif') is-invalid @enderror" 
                        id="id_tarif" 
                        name="id_tarif" 
                        required>
                    <option value="">Sélectionnez un tarif</option>
                    @foreach($tarifs as $tarif)
                        <option value="{{ $tarif->id_tarif }}" {{ old('id_tarif') == $tarif->id_tarif ? 'selected' : '' }}>
                            Inscription: {{ number_format($tarif->inscription, 0, ',', ' ') }} FCFA - 
                            Mensualité: {{ number_format($tarif->mensualite, 0, ',', ' ') }} FCFA - 
                            Total: {{ number_format($tarif->inscription + ($tarif->mensualite * 10), 0, ',', ' ') }} FCFA
                        </option>
                    @endforeach
                </select>
                @error('id_tarif')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="date_attribution" class="form-label">Date d'attribution <span class="text-danger">*</span></label>
                <input type="date" 
                       class="form-control @error('date_attribution') is-invalid @enderror" 
                       id="date_attribution" 
                       name="date_attribution" 
                       value="{{ old('date_attribution', date('Y-m-d')) }}" 
                       required>
                @error('date_attribution')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> 
                <strong>Attention:</strong> Si la classe a déjà un tarif actif, il sera automatiquement désactivé.
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-link"></i> Rattacher le tarif
                </button>
                <a href="{{ route('tarif-classe.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection