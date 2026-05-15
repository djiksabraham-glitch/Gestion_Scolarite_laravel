@extends('layouts.app')

@section('title', 'Modifier une année académique')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier l'année académique</h1>
    <a href="{{ route('annees-academiques.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="/annees-academiques/{{ $annee->id_annee_ac }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="annee_ac" class="form-label">Année académique <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('annee_ac') is-invalid @enderror" 
                       id="annee_ac" 
                       name="annee_ac" 
                       value="{{ old('annee_ac', $annee->annee_ac) }}" 
                       required>
                <div class="form-text">Format: AAAA-AAAA (ex: 2024-2025)</div>
                @error('annee_ac')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
                <a href="{{ route('annees-academiques.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection