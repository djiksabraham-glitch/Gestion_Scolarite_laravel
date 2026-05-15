<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Filiere;
use App\Models\SousNiveau;
use App\Models\AnneeAcademique;
use App\Services\ClasseService;
use App\Http\Requests\StoreClasseRequest;
use App\Http\Requests\UpdateClasseRequest;
use App\Exceptions\BusinessException;

class ClasseController extends Controller
{
    public function __construct(private ClasseService $service) {}

    public function index()
    {
        $classes = Classe::with(['filiere', 'sousNiveau.niveau', 'anneeAcademique', 'tarifActif'])
            ->latest()
            ->paginate(10);

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create', [
            'filieres' => Filiere::all(),
            'sousNiveaux' => SousNiveau::with('niveau')->get(),
            'annees' => AnneeAcademique::all()
        ]);
    }

    public function store(StoreClasseRequest $request)
    {
        try {
            $this->service->create($request->validated());

            return redirect()->route('classes.index')
                ->with('success', 'Classe créée avec succès.');

        } catch (BusinessException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show($id_classe)
    {
        $classe = Classe::with(['filiere', 'sousNiveau.niveau', 'anneeAcademique', 'tarifActif'])
            ->findOrFail($id_classe);

        return view('classes.show', compact('classe'));
    }

    public function edit($id_classe)
    {
        return view('classes.edit', [
            'classe' => Classe::findOrFail($id_classe),
            'filieres' => Filiere::all(),
            'sousNiveaux' => SousNiveau::with('niveau')->get(),
            'annees' => AnneeAcademique::all()
        ]);
    }

    public function update(UpdateClasseRequest $request, $id_classe)
    {
        try {
            $classe = Classe::findOrFail($id_classe);

            $this->service->update($classe, $request->validated());

            return redirect()->route('classes.index')
                ->with('success', 'Classe mise à jour avec succès.');

        } catch (BusinessException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id_classe)
    {
        try {
            $classe = Classe::findOrFail($id_classe);

            $this->service->delete($classe);

            return redirect()->route('classes.index')
                ->with('success', 'Classe supprimée avec succès.');

        } catch (BusinessException $e) {
            return redirect()->route('classes.index')
                ->with('error', $e->getMessage());
        }
    }
}