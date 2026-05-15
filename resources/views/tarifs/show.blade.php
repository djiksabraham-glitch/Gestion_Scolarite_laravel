@extends('layouts.app')

@section('title', 'Détails du tarif')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails du tarif</h1>
    <div>
        @if($tarif->est_modifiable)
            <a href="/tarifs/{{ $tarif->id_tarif }}/edit" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
        @endif
        <a href="{{ route('tarifs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Informations financières</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">ID</th>
                        <td>{{ $tarif->id_tarif }}</td>
                    </tr>
                    <tr>
                        <th>Frais d'inscription</th>
                        <td class="text-primary fw-bold">{{ number_format($tarif->inscription, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    <tr>
                        <th>Mensualité</th>
                        <td class="text-primary fw-bold">{{ number_format($tarif->mensualite, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    <tr>
                        <th>Total année scolaire</th>
                        <td class="text-success fw-bold">
                            {{ number_format($tarif->inscription + ($tarif->mensualite * 10), 0, ',', ' ') }} FCFA
                            <small class="text-muted d-block">(10 mois)</small>
                        </td>
                    </tr>
                    <tr>
                        <th>Modifiable</th>
                        <td>
                            @if($tarif->est_modifiable)
                                <span class="badge bg-success">Oui</span>
                            @else
                                <span class="badge bg-danger">Non (utilisé avec inscrits)</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Date de création</th>
                        <td>{{ $tarif->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Dernière modification</th>
                        <td>{{ $tarif->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Classes utilisant ce tarif</h5>
                <span class="badge bg-info">{{ $tarif->tarifClasses->count() }} rattachement(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($tarif->tarifClasses as $rattachement)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $rattachement->classe->nom_classe ?? 'N/A' }}</strong>
                                <br>
                                <small class="text-muted">
                                    Code: {{ $rattachement->classe->code_classe ?? 'N/A' }}
                                </small>
                                <br>
                                <small class="text-muted">
                                    Inscrits: {{ $rattachement->classe->nombre_inscrits ?? 0 }}
                                </small>
                            </div>
                            <div class="text-end">
                                @if($rattachement->actif)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                                <br>
                                <small class="text-muted">
                                    Depuis: {{ $rattachement->date_attribution ? $rattachement->date_attribution->format('d/m/Y') : 'N/A' }}
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center py-4 text-muted">
                            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                            Ce tarif n'est utilisé par aucune classe
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection