@extends('layouts.app')

@section('title', 'Ajouter une filière')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter une filière</h1>
    <a href="{{ route('filieres.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('filieres.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="code" class="form-label">Code <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('code') is-invalid @enderror" 
                       id="code" 
                       name="code" 
                       value="{{ old('code') }}" 
                       placeholder="Ex: SCI"
                       required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nom_filiere" class="form-label">Nom de la filière <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('nom_filiere') is-invalid @enderror" 
                       id="nom_filiere" 
                       name="nom_filiere" 
                       value="{{ old('nom_filiere') }}" 
                       placeholder="Ex: Scientifique"
                       required>
                @error('nom_filiere')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="{{ route('filieres.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection