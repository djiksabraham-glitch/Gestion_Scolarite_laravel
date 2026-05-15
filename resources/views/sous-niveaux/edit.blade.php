@extends('layouts.app')

@section('title', 'Modifier un sous-niveau')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier le sous-niveau</h1>
    <a href="{{ route('sous-niveaux.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="/sous-niveaux/{{ $sousNiveau->id_sousNiveau }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nom_sousNiveau" class="form-label">Nom du sous-niveau <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('nom_sousNiveau') is-invalid @enderror" 
                       id="nom_sousNiveau" 
                       name="nom_sousNiveau" 
                       value="{{ old('nom_sousNiveau', $sousNiveau->nom_sousNiveau) }}" 
                       required>
                @error('nom_sousNiveau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="niveau_id" class="form-label">Niveau parent <span class="text-danger">*</span></label>
                <select class="form-select @error('niveau_id') is-invalid @enderror" 
                        id="niveau_id" 
                        name="niveau_id" 
                        required>
                    <option value="">Sélectionnez un niveau</option>
                    @foreach($niveaux as $niveau)
                        <option value="{{ $niveau->id_niveau }}" 
                            {{ old('niveau_id', $sousNiveau->niveau_id) == $niveau->id_niveau ? 'selected' : '' }}>
                            {{ $niveau->nom_niveau }}
                        </option>
                    @endforeach
                </select>
                @error('niveau_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
                <a href="{{ route('sous-niveaux.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection