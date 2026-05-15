@extends('layouts.app')

@section('title', 'Modifier un tarif')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier le tarif</h1>
    <a href="{{ route('tarifs.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if(!$tarif->est_modifiable)
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> 
                Ce tarif ne peut plus être modifié car il est rattaché à des classes avec des inscrits.
            </div>
        @endif

        <form action="/tarifs/{{ $tarif->id_tarif }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="inscription" class="form-label">Frais d'inscription (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('inscription') is-invalid @enderror" 
                               id="inscription" 
                               name="inscription" 
                               value="{{ old('inscription', $tarif->inscription) }}" 
                               min="0"
                               step="1000"
                               {{ !$tarif->est_modifiable ? 'disabled' : '' }}
                               required>
                        @error('inscription')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="mensualite" class="form-label">Mensualité (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('mensualite') is-invalid @enderror" 
                               id="mensualite" 
                               name="mensualite" 
                               value="{{ old('mensualite', $tarif->mensualite) }}" 
                               min="0"
                               step="1000"
                               {{ !$tarif->est_modifiable ? 'disabled' : '' }}
                               required>
                        @error('mensualite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Total annuel : 
                <strong>{{ number_format($tarif->inscription + ($tarif->mensualite * 10), 0, ',', ' ') }} FCFA</strong>
            </div>

            <div class="mt-4">
                @if($tarif->est_modifiable)
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                @endif
                <a href="{{ route('tarifs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection