@extends('layouts.app')

@section('title', 'Modifier un niveau')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier le niveau</h1>
    <a href="{{ route('niveaux.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="/niveaux/{{ $niveau->id_niveau }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nom_niveau" class="form-label">Nom du niveau <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('nom_niveau') is-invalid @enderror" 
                       id="nom_niveau" 
                       name="nom_niveau" 
                       value="{{ old('nom_niveau', $niveau->nom_niveau) }}" 
                       required>
                @error('nom_niveau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
                <a href="{{ route('niveaux.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection