@extends('layouts.app')

@section('title', 'Liste des niveaux')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Niveaux</h1>
    <a href="{{ route('niveaux.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Ajouter un niveau
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom du niveau</th>
                        <th>Nombre de sous-niveaux</th>
                        <th>Date création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($niveaux as $niveau)
                    <tr>
                        <td>{{ $niveau->id_niveau }}</td>
                        <td>{{ $niveau->nom_niveau }}</td>
                        <td><span class="badge bg-info">{{ $niveau->sous_niveaux_count }}</span></td>
                        <td>{{ $niveau->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/niveaux/{{ $niveau->id_niveau }}" 
                                   class="btn btn-sm btn-info text-white" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/niveaux/{{ $niveau->id_niveau }}/edit" 
                                   class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="/niveaux/{{ $niveau->id_niveau }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce niveau ?')">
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
                            <i class="fas fa-layer-group fa-3x mb-3 d-block"></i>
                            Aucun niveau trouvé
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $niveaux->links() }}
        </div>
    </div>
</div>
@endsection