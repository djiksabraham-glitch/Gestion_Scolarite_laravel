{{-- resources/views/annees-academiques/create.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer une année académique</h1>
    
    <form action="{{ route('annees-academiques.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="annee_ac">Année académique</label>
            <input type="text" name="annee_ac" id="annee_ac" class="form-control" 
                   placeholder="Ex: 2024-2025" required>
            @error('annee_ac')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="date_debut">Date de début</label>
            <input type="date" name="date_debut" id="date_debut" class="form-control" required>
            @error('date_debut')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="date_fin">Date de fin</label>
            <input type="date" name="date_fin" id="date_fin" class="form-control" required>
            @error('date_fin')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('annees-academiques.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection