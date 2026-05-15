@extends('layouts.app')

@section('title', 'Détails de l\'année académique')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails de l'année académique</h1>
    <div>
        <a href="/annees-academiques/{{ $annee->id_annee_ac }}/edit" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modifier
        </a>
        <a href="{{ route('annees-academiques.index') }}" class="btn btn-secondary">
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
                        <td>{{ $annee->id_annee_ac }}</td>
                    </tr>
                    <tr>
                        <th>Année académique</th>
                        <td><span class="badge bg-success">{{ $annee->annee_ac }}</span></td>
                    </tr>
                    <tr>
                        <th>Date de création</th>
                        <td>{{ $annee->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Dernière modification</th>
                        <td>{{ $annee->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Classes associées</h5>
                <span class="badge bg-info">{{ $annee->classes->count() }} classe(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($annee->classes as $classe)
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
                            Aucune classe associée à cette année académique
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection