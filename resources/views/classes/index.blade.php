@extends('layouts.app')

@section('title', 'Liste des classes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Classes</h1>
    <a href="{{ route('classes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Ajouter une classe
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Code</th>
                        <th>Filière</th>
                        <th>Sous-niveau</th>
                        <th>Niveau</th>
                        <th>Année acad.</th>
                        <th>Inscrits</th>
                        <th>Tarif actif</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $classe)
                    <tr>
                        <td>{{ $classe->id_classe }}</td>
                        <td>{{ $classe->nom_classe }}</td>
                        <td><span class="badge bg-secondary">{{ $classe->code_classe }}</span></td>
                        <td>{{ $classe->filiere->nom_filiere ?? 'N/A' }}</td>
                        <td>{{ $classe->sousNiveau->nom_sousNiveau ?? 'N/A' }}</td>
                        <td>{{ $classe->sousNiveau->niveau->nom_niveau ?? 'N/A' }}</td>
                        <td>{{ $classe->anneeAcademique->annee_ac ?? 'N/A' }}</td>
                        <td><span class="badge bg-info">{{ $classe->nombre_inscrits }}</span></td>
                        <td>
                            @if($classe->tarifActif->first())
                                <span class="badge bg-success">
                                    {{ number_format($classe->tarifActif->first()->inscription ?? 0, 0, ',', ' ') }} FCFA
                                </span>
                            @else
                                <span class="badge bg-warning">Aucun</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/classes/{{ $classe->id_classe }}" 
                                   class="btn btn-sm btn-info text-white" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/classes/{{ $classe->id_classe }}/edit" 
                                   class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('classes.historique-tarifs', $classe->id_classe) }}" 
                                   class="btn btn-sm btn-secondary" title="Historique des tarifs">
                                    <i class="fas fa-history"></i>
                                </a>
                                <form action="/classes/{{ $classe->id_classe }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette classe ?')">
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
                        <td colspan="10" class="text-center py-4 text-muted">
                            <i class="fas fa-chalkboard fa-3x mb-3 d-block"></i>
                            Aucune classe trouvée
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $classes->links() }}
        </div>
    </div>
</div>
@endsection