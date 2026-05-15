@extends('layouts.app')

@section('title', 'Liste des filières')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Filières</h1>
    <a href="{{ route('filieres.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Ajouter une filière
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Nom de la filière</th>
                        <th>Nombre de classes</th>
                        <th>Date création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($filieres as $filiere)
                    <tr>
                        <td>{{ $filiere->id }}</td>
                        <td><span class="badge bg-secondary">{{ $filiere->code }}</span></td>
                        <td>{{ $filiere->nom_filiere }}</td>
                        <td><span class="badge bg-info">{{ $filiere->classes_count }}</span></td>
                        <td>{{ $filiere->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="/filieres/{{ $filiere->id }}" 
                                   class="btn btn-sm btn-info text-white" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/filieres/{{ $filiere->id }}/edit" 
                                   class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="/filieres/{{ $filiere->id }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette filière ?')">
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
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-graduation-cap fa-3x mb-3 d-block"></i>
                            Aucune filière trouvée
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $filieres->links() }}
        </div>
    </div>
</div>
@endsection