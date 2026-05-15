@extends('layouts.app')

@section('title', 'Historique des tarifs de la classe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Historique des tarifs - {{ $classe->nom_classe }}</h1>
    <a href="{{ route('classes.show', $classe->id_classe) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour à la classe
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tarif</th>
                        <th>Statut</th>
                        <th>Date attribution</th>
                        <th>Date désactivation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($historique as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>
                            <span class="badge bg-info">
                                Inscription: {{ number_format($item->tarif->inscription ?? 0, 0, ',', ' ') }} FCFA
                            </span>
                            <br>
                            <span class="badge bg-secondary mt-1">
                                Mensualité: {{ number_format($item->tarif->mensualite ?? 0, 0, ',', ' ') }} FCFA
                            </span>
                        </td>
                        <td>
                            @if($item->actif)
                                <span class="badge bg-success">Actif</span>
                            @else
                                <span class="badge bg-danger">Inactif</span>
                            @endif
                        </td>
                        <td>{{ $item->date_attribution ? $item->date_attribution->format('d/m/Y') : '-' }}</td>
                        <td>{{ $item->date_desactivation ? $item->date_desactivation->format('d/m/Y') : '-' }}</td>
                        <td>
                            <a href="/tarif-classe/{{ $item->id }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i> Détails
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-history fa-3x mb-3 d-block"></i>
                            Aucun historique pour cette classe
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection