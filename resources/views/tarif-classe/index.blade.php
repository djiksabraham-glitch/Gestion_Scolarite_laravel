@extends('layouts.app')

@section('title', 'Rattachements Tarifs-Classes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Rattachements Tarifs-Classes</h1>
    <a href="{{ route('tarif-classe.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Nouveau rattachement
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Classe</th>
                        <th>Tarif</th>
                        <th>Statut</th>
                        <th>Date attribution</th>
                        <th>Date désactivation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rattachements as $rattachement)
                    <tr>
                        <td>{{ $rattachement->id }}</td>
                        <td>
                            <strong>{{ $rattachement->classe->nom_classe ?? 'N/A' }}</strong>
                            <br>
                            <small class="text-muted">{{ $rattachement->classe->code_classe ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                Inscription: {{ number_format($rattachement->tarif->inscription ?? 0, 0, ',', ' ') }} FCFA
                            </span>
                            <br>
                            <span class="badge bg-secondary">
                                Mensualité: {{ number_format($rattachement->tarif->mensualite ?? 0, 0, ',', ' ') }} FCFA
                            </span>
                        </td>
                        <td>
                            @if($rattachement->actif)
                                <span class="badge bg-success">Actif</span>
                            @else
                                <span class="badge bg-danger">Inactif</span>
                            @endif
                        </td>
                        <td>{{ $rattachement->date_attribution ? $rattachement->date_attribution->format('d/m/Y') : '-' }}</td>
                        <td>{{ $rattachement->date_desactivation ? $rattachement->date_desactivation->format('d/m/Y') : '-' }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/tarif-classe/{{ $rattachement->id }}" 
                                   class="btn btn-sm btn-info text-white" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($rattachement->actif && $rattachement->classe->nombre_inscrits == 0)
                                    <form action="/tarif-classe/{{ $rattachement->id }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rattachement ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-link fa-3x mb-3 d-block"></i>
                            Aucun rattachement trouvé
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $rattachements->links() }}
        </div>
    </div>
</div>
@endsection