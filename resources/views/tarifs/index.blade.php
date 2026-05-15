@extends('layouts.app')

@section('title', 'Liste des tarifs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Tarifs</h1>
    <a href="{{ route('tarifs.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Ajouter un tarif
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Inscription</th>
                        <th>Mensualité</th>
                        <th>Total annuel</th>
                        <th>Modifiable</th>
                        <th>Nombre d'utilisations</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tarifs as $tarif)
                    <tr>
                        <td>{{ $tarif->id_tarif }}</td>
                        <td>{{ number_format($tarif->inscription, 0, ',', ' ') }} FCFA</td>
                        <td>{{ number_format($tarif->mensualite, 0, ',', ' ') }} FCFA</td>
                        <td><strong>{{ number_format($tarif->inscription + ($tarif->mensualite * 10), 0, ',', ' ') }} FCFA</strong></td>
                        <td>
                            @if($tarif->est_modifiable)
                                <span class="badge bg-success">Oui</span>
                            @else
                                <span class="badge bg-danger">Non</span>
                            @endif
                        </td>
                        <td><span class="badge bg-info">{{ $tarif->tarif_classes_count ?? 0 }}</span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/tarifs/{{ $tarif->id_tarif }}" 
                                   class="btn btn-sm btn-info text-white" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/tarifs/{{ $tarif->id_tarif }}/edit" 
                                   class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="/tarifs/{{ $tarif->id_tarif }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce tarif ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-tag fa-3x mb-3 d-block"></i>
                            Aucun tarif trouvé
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $tarifs->links() }}
        </div>
    </div>
</div>
@endsection