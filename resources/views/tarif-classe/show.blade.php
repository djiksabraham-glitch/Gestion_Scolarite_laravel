@extends('layouts.app')

@section('title', 'Détails du rattachement')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails du rattachement</h1>
    <div>
        <a href="{{ route('tarif-classe.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Informations du rattachement</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">ID</th>
                        <td>{{ $rattachement->id }}</td>
                    </tr>
                    <tr>
                        <th>Classe</th>
                        <td>
                            <strong>{{ $rattachement->classe->nom_classe ?? 'N/A' }}</strong>
                            <br>
                            <small class="text-muted">Code: {{ $rattachement->classe->code_classe ?? 'N/A' }}</small>
                        </td>
                    </tr>
                    <tr>
                        <th>Tarif</th>
                        <td>
                            <span class="badge bg-info">Inscription: {{ number_format($rattachement->tarif->inscription ?? 0, 0, ',', ' ') }} FCFA</span>
                            <br>
                            <span class="badge bg-secondary mt-1">Mensualité: {{ number_format($rattachement->tarif->mensualite ?? 0, 0, ',', ' ') }} FCFA</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Statut</th>
                        <td>
                            @if($rattachement->actif)
                                <span class="badge bg-success">Actif</span>
                            @else
                                <span class="badge bg-danger">Inactif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Date d'attribution</th>
                        <td>{{ $rattachement->date_attribution ? $rattachement->date_attribution->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Date de désactivation</th>
                        <td>{{ $rattachement->date_desactivation ? $rattachement->date_desactivation->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Date de création</th>
                        <td>{{ $rattachement->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Informations sur la classe</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">Nom</th>
                        <td>{{ $rattachement->classe->nom_classe ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Code</th>
                        <td>{{ $rattachement->classe->code_classe ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Filière</th>
                        <td>{{ $rattachement->classe->filiere->nom_filiere ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Sous-niveau</th>
                        <td>{{ $rattachement->classe->sousNiveau->nom_sousNiveau ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Niveau</th>
                        <td>{{ $rattachement->classe->sousNiveau->niveau->nom_niveau ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Année académique</th>
                        <td>{{ $rattachement->classe->anneeAcademique->annee_ac ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Nombre d'inscrits</th>
                        <td>{{ $rattachement->classe->nombre_inscrits ?? 0 }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection