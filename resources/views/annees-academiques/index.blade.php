{{-- resources/views/annees-academiques/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Années académiques</h1>
        <a href="{{ route('annees-academiques.create') }}" class="btn btn-primary">
            + Nouvelle année
        </a>
    </div>
    
    {{-- Messages flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Année</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($annees as $annee)
                <tr>
                    <td>{{ $annee->id_annee_ac }}</td>
                    <td>{{ $annee->annee_ac }}</td>
                    <td>{{ $annee->date_debut?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $annee->date_fin?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        @php
                            $badgeColor = match($annee->statut) {
                                'brouillon' => 'secondary',
                                'publie' => 'info',
                                'ouverture_inscription' => 'success',
                                'fermeture_inscription' => 'warning',
                                'cloturee' => 'danger',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $badgeColor }}">
                            {{ ucfirst(str_replace('_', ' ', $annee->statut)) }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            {{-- Boutons selon le statut --}}
                            @if($annee->statut === 'brouillon')
                                <form action="{{ route('annees-academiques.publier', $annee->id_annee_ac) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" 
                                            onclick="return confirm('Publier cette année ?')">
                                        📢 Publier
                                    </button>
                                </form>
                            @endif
                            
                            @if($annee->statut === 'publie')
                                <form action="{{ route('annees-academiques.ouvrir-inscriptions', $annee->id_annee_ac) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary"
                                            onclick="return confirm('Ouvrir les inscriptions ?')">
                                        📝 Ouvrir inscriptions
                                    </button>
                                </form>
                            @endif
                            
                            @if($annee->statut === 'ouverture_inscription')
                                <form action="{{ route('annees-academiques.fermer-inscriptions', $annee->id_annee_ac) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning"
                                            onclick="return confirm('Fermer les inscriptions ?')">
                                        🔒 Fermer inscriptions
                                    </button>
                                </form>
                            @endif
                            
                            @if($annee->statut === 'fermeture_inscription')
                                <form action="{{ route('annees-academiques.cloturer', $annee->id_annee_ac) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Clôturer cette année ?')">
                                        🏁 Clôturer
                                    </button>
                                </form>
                            @endif
                            
                            {{-- Boutons edit/delete toujours disponibles si non cloturée --}}
                            @if($annee->statut !== 'cloturee')
                                <a href="{{ route('annees-academiques.edit', $annee->id_annee_ac) }}" 
                                   class="btn btn-sm btn-info">
                                    ✏️ Modifier
                                </a>
                                
                                <form action="{{ route('annees-academiques.destroy', $annee->id_annee_ac) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Supprimer cette année ?')">
                                        🗑️ Supprimer
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Aucune année académique trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $annees->links() }}
</div>
@endsection