@extends('layouts.app')

@section('title', 'Détails du sous-niveau')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails du sous-niveau</h1>
    <div>
        <a href="/sous-niveaux/{{ $sousNiveau->id_sousNiveau }}/edit" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modifier
        </a>
        <a href="{{ route('sous-niveaux.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Informations générales</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">ID</th>
                        <td>{{ $sousNiveau->id_sousNiveau }}</td>
                    </tr>
                    <tr>
                        <th>Nom du sous-niveau</th>
                        <td>{{ $sousNiveau->nom_sousNiveau }}</td>
                    </tr>
                    <tr>
                        <th>Niveau parent</th>
                        <td>
                            <a href="/niveaux/{{ $sousNiveau->niveau->id_niveau ?? '' }}" class="text-decoration-none">
                                {{ $sousNiveau->niveau->nom_niveau ?? 'N/A' }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Date de création</th>
                        <td>{{ $sousNiveau->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Dernière modification</th>
                        <td>{{ $sousNiveau->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Classes associées</h5>
                <span class="badge bg-info">{{ $sousNiveau->classes->count() }} classe(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($sousNiveau->classes as $classe)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $classe->nom_classe }}</strong>
                                <br>
                                <small class="text-muted">{{ $classe->code_classe }}</small>
                            </div>
                            <a href="/classes/{{ $classe->id_classe }}" class="btn btn-sm btn-outline-primary">
                                Voir
                            </a>
                        </div>
                    @empty
                        <div class="list-group-item text-center py-4 text-muted">
                            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                            Aucune classe associée à ce sous-niveau
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection