@extends('layouts.app')

@section('title', 'Ajouter un tarif')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter un tarif</h1>
    <a href="{{ route('tarifs.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('tarifs.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="inscription" class="form-label">Frais d'inscription (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('inscription') is-invalid @enderror" 
                               id="inscription" 
                               name="inscription" 
                               value="{{ old('inscription') }}" 
                               min="0"
                               step="1000"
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
                               value="{{ old('mensualite') }}" 
                               min="0"
                               step="1000"
                               required>
                        @error('mensualite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Le total annuel sera calculé automatiquement : inscription + (mensualité × 10 mois)
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="{{ route('tarifs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection