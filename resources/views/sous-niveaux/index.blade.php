@extends('layouts.app')

@section('title', 'Liste des sous-niveaux')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Sous-niveaux</h1>
    <a href="{{ route('sous-niveaux.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Ajouter un sous-niveau
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom du sous-niveau</th>
                        <th>Niveau parent</th>
                        <th>Nombre de classes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sousNiveaux as $sousNiveau)
                    <tr>
                        <td>{{ $sousNiveau->id_sousNiveau }}</td>
                        <td>{{ $sousNiveau->nom_sousNiveau }}</td>
                        <td><span class="badge bg-secondary">{{ $sousNiveau->niveau->nom_niveau ?? 'N/A' }}</span></td>
                        <td><span class="badge bg-info">{{ $sousNiveau->classes_count }}</span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/sous-niveaux/{{ $sousNiveau->id_sousNiveau }}" 
                                   class="btn btn-sm btn-info text-white" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/sous-niveaux/{{ $sousNiveau->id_sousNiveau }}/edit" 
                                   class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="/sous-niveaux/{{ $sousNiveau->id_sousNiveau }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce sous-niveau ?')">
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
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="fas fa-level-down-alt fa-3x mb-3 d-block"></i>
                            Aucun sous-niveau trouvé
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $sousNiveaux->links() }}
        </div>
    </div>
</div>
@endsection