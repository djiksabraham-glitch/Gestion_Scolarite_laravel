@extends('layouts.app')

@section('title', 'Ajouter une classe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter une classe</h1>
    <a href="{{ route('classes.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('classes.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nom_classe" class="form-label">Nom de la classe <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nom_classe') is-invalid @enderror" 
                               id="nom_classe" 
                               name="nom_classe" 
                               value="{{ old('nom_classe') }}" 
                               placeholder="Ex: 6ème A"
                               required>
                        @error('nom_classe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="code_classe" class="form-label">Code de la classe <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('code_classe') is-invalid @enderror" 
                               id="code_classe" 
                               name="code_classe" 
                               value="{{ old('code_classe') }}" 
                               placeholder="Ex: 6A"
                               required>
                        @error('code_classe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="filiere_id" class="form-label">Filière <span class="text-danger">*</span></label>
                        <select class="form-select @error('filiere_id') is-invalid @enderror" 
                                id="filiere_id" 
                                name="filiere_id" 
                                required>
                            <option value="">Sélectionnez une filière</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                    {{ $filiere->code }} - {{ $filiere->nom_filiere }}
                                </option>
                            @endforeach
                        </select>
                        @error('filiere_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sous_niveau_id" class="form-label">Sous-niveau <span class="text-danger">*</span></label>
                        <select class="form-select @error('sous_niveau_id') is-invalid @enderror" 
                                id="sous_niveau_id" 
                                name="sous_niveau_id" 
                                required>
                            <option value="">Sélectionnez un sous-niveau</option>
                            @foreach($sousNiveaux as $sousNiveau)
                                <option value="{{ $sousNiveau->id_sousNiveau }}" {{ old('sous_niveau_id') == $sousNiveau->id_sousNiveau ? 'selected' : '' }}>
                                    {{ $sousNiveau->nom_sousNiveau }} ({{ $sousNiveau->niveau->nom_niveau ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('sous_niveau_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="annee_academique_id" class="form-label">Année académique <span class="text-danger">*</span></label>
                        <select class="form-select @error('annee_academique_id') is-invalid @enderror" 
                                id="annee_academique_id" 
                                name="annee_academique_id" 
                                required>
                            <option value="">Sélectionnez une année</option>
                            @foreach($annees as $annee)
                                <option value="{{ $annee->id_annee_ac }}" {{ old('annee_academique_id') == $annee->id_annee_ac ? 'selected' : '' }}>
                                    {{ $annee->annee_ac }}
                                </option>
                            @endforeach
                        </select>
                        @error('annee_academique_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nombre_inscrits" class="form-label">Nombre d'inscrits</label>
                        <input type="number" 
                               class="form-control @error('nombre_inscrits') is-invalid @enderror" 
                               id="nombre_inscrits" 
                               name="nombre_inscrits" 
                               value="{{ old('nombre_inscrits', 0) }}" 
                               min="0">
                        @error('nombre_inscrits')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="{{ route('classes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection