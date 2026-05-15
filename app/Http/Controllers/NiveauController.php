<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use App\Services\NiveauService;
use App\Http\Requests\StoreNiveauRequest;
use App\Http\Requests\UpdateNiveauRequest;
use App\Exceptions\BusinessRuleException;

class NiveauController extends Controller
{
    public function __construct(
        private NiveauService $service
    ) {}

    public function index()
    {
        $niveaux = Niveau::withCount('sousNiveaux')->latest()->paginate(10);
        return view('niveaux.index', compact('niveaux'));
    }

    public function create()
    {
        return view('niveaux.create');
    }

    public function store(StoreNiveauRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau créé avec succès.');
    }

    public function show($id_niveau)
    {
        $niveau = Niveau::with('sousNiveaux')->findOrFail($id_niveau);
        return view('niveaux.show', compact('niveau'));
    }

    public function edit($id_niveau)
    {
        $niveau = Niveau::findOrFail($id_niveau);
        return view('niveaux.edit', compact('niveau'));
    }

    public function update(UpdateNiveauRequest $request, $id_niveau)
    {
        $niveau = Niveau::findOrFail($id_niveau);

        $this->service->update($niveau, $request->validated());

        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau mis à jour avec succès.');
    }

    public function destroy($id_niveau)
    {
        $niveau = Niveau::findOrFail($id_niveau);

        try {
            $this->service->delete($niveau);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau supprimé avec succès.');
    }
}