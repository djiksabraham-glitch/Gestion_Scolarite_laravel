<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use App\Models\SousNiveau;
use App\Services\SousNiveauService;
use App\Http\Requests\StoreSousNiveauRequest;
use App\Http\Requests\UpdateSousNiveauRequest;
use App\Exceptions\BusinessRuleException;

class SousNiveauController extends Controller
{
    public function __construct(
        private SousNiveauService $service
    ) {}

    public function index()
    {
        $sousNiveaux = SousNiveau::with('niveau')
            ->withCount('classes')
            ->latest()
            ->paginate(10);

        return view('sous-niveaux.index', compact('sousNiveaux'));
    }

    public function create()
    {
        $niveaux = Niveau::all();
        return view('sous-niveaux.create', compact('niveaux'));
    }

    public function store(StoreSousNiveauRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('sous-niveaux.index')
            ->with('success', 'Sous-niveau créé avec succès.');
    }

    public function show($id_sousNiveau)
    {
        $sousNiveau = SousNiveau::with(['niveau', 'classes'])->findOrFail($id_sousNiveau);
        return view('sous-niveaux.show', compact('sousNiveau'));
    }

    public function edit($id_sousNiveau)
    {
        $sousNiveau = SousNiveau::findOrFail($id_sousNiveau);
        $niveaux = Niveau::all();

        return view('sous-niveaux.edit', compact('sousNiveau', 'niveaux'));
    }

    public function update(UpdateSousNiveauRequest $request, $id_sousNiveau)
    {
        $sousNiveau = SousNiveau::findOrFail($id_sousNiveau);

        $this->service->update($sousNiveau, $request->validated());

        return redirect()->route('sous-niveaux.index')
            ->with('success', 'Sous-niveau mis à jour avec succès.');
    }

    public function destroy($id_sousNiveau)
    {
        $sousNiveau = SousNiveau::findOrFail($id_sousNiveau);

        try {
            $this->service->delete($sousNiveau);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('sous-niveaux.index')
            ->with('success', 'Sous-niveau supprimé avec succès.');
    }
}