@extends('layouts.app')

@section('title', 'Détails de la classe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails de la classe</h1>
    <div>
        <a href="/classes/{{ $classe->id_classe }}/edit" class="btn btn-warning">
            <i class="fas fa-edit"></i> Modifier
        </a>
        <a href="{{ route('tarif-classe.create') }}?id_classe={{ $classe->id_classe }}" class="btn btn-primary">
            <i class="fas fa-link"></i> Rattacher un tarif
        </a>
        <a href="{{ route('classes.historique-tarifs', $classe->id_classe) }}" class="btn btn-info text-white">
            <i class="fas fa-history"></i> Historique
        </a>
        <a href="{{ route('classes.index') }}" class="btn btn-secondary">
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
                        <td>{{ $classe->id_classe }}</td>
                    </tr>
                    <tr>
                        <th>Nom de la classe</th>
                        <td>{{ $classe->nom_classe }}</td>
                    </tr>
                    <tr>
                        <th>Code</th>
                        <td><span class="badge bg-secondary">{{ $classe->code_classe }}</span></td>
                    </tr>
                    <tr>
                        <th>Filière</th>
                        <td>
                            <a href="/filieres/{{ $classe->filiere->id ?? '' }}" class="text-decoration-none">
                                {{ $classe->filiere->nom_filiere ?? 'N/A' }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Sous-niveau</th>
                        <td>
                            <a href="/sous-niveaux/{{ $classe->sousNiveau->id_sousNiveau ?? '' }}" class="text-decoration-none">
                                {{ $classe->sousNiveau->nom_sousNiveau ?? 'N/A' }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Niveau</th>
                        <td>
                            {{ $classe->sousNiveau->niveau->nom_niveau ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Année académique</th>
                        <td>
                            <a href="/annees-academiques/{{ $classe->anneeAcademique->id_annee_ac ?? '' }}" class="text-decoration-none">
                                {{ $classe->anneeAcademique->annee_ac ?? 'N/A' }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Nombre d'inscrits</th>
                        <td>{{ $classe->nombre_inscrits }}</td>
                    </tr>
                    <tr>
                        <th>Date de création</th>
                        <td>{{ $classe->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Dernière modification</th>
                        <td>{{ $classe->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Tarif actuel</h5>
            </div>
            <div class="card-body">
                @if($classe->tarifActif->first())
                    @php $tarif = $classe->tarifActif->first(); @endphp
                    <div class="text-center mb-4">
                        <div class="display-4 text-primary">
                            {{ number_format($tarif->inscription + ($tarif->mensualite * 10), 0, ',', ' ') }} FCFA
                        </div>
                        <p class="text-muted">Total annuel par élève</p>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="border rounded p-3 text-center">
                                <h6 class="text-muted mb-2">Frais d'inscription</h6>
                                <h5 class="text-primary mb-0">{{ number_format($tarif->inscription, 0, ',', ' ') }} FCFA</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 text-center">
                                <h6 class="text-muted mb-2">Mensualité</h6>
                                <h5 class="text-info mb-0">{{ number_format($tarif->mensualite, 0, ',', ' ') }} FCFA</h5>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            Attribué le: {{ $classe->tarifActif->first()->pivot->date_attribution->format('d/m/Y') }}
                        </small>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <p>Aucun tarif actif pour cette classe</p>
                        <a href="{{ route('tarif-classe.create') }}?id_classe={{ $classe->id_classe }}" class="btn btn-primary">
                            <i class="fas fa-link"></i> Rattacher un tarif
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Derniers tarifs</h5>
                <a href="{{ route('classes.historique-tarifs', $classe->id_classe) }}" class="btn btn-sm btn-info">
                    Voir tout
                </a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($classe->historiqueTarifs()->with('tarif')->limit(3)->get() as $item)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ number_format($item->tarif->inscription ?? 0, 0, ',', ' ') }} FCFA</strong>
                                <br>
                                <small class="text-muted">
                                    Du {{ $item->date_attribution->format('d/m/Y') }}
                                </small>
                            </div>
                            @if($item->actif)
                                <span class="badge bg-success">Actuel</span>
                            @else
                                <span class="badge bg-secondary">Ancien</span>
                            @endif
                        </div>
                    @empty
                        <div class="list-group-item text-center py-3 text-muted">
                            Aucun historique
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection