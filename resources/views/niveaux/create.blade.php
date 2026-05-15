@extends('layouts.app')

@section('title', 'Ajouter un niveau')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter un niveau</h1>
    <a href="{{ route('niveaux.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('niveaux.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nom_niveau" class="form-label">Nom du niveau <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('nom_niveau') is-invalid @enderror" 
                       id="nom_niveau" 
                       name="nom_niveau" 
                       value="{{ old('nom_niveau') }}" 
                       placeholder="Ex: Primaire, Collège, Lycée..."
                       required>
                @error('nom_niveau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="{{ route('niveaux.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection