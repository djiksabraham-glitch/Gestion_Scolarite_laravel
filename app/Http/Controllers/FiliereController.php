<?php
namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;
use App\Services\FiliereService;
use App\Http\Requests\StoreFiliereRequest;
use App\Http\Requests\UpdateFiliereRequest;
use App\Exceptions\BusinessRuleException;

class FiliereController extends Controller
{
    public function __construct(
        private FiliereService $service
    ) {}

    public function index()
    {
        $filieres = Filiere::withCount('classes')->latest()->paginate(10);
        return view('filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('filieres.create');
    }

    public function store(StoreFiliereRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('filieres.index')
            ->with('success', 'Filière créée avec succès.');
    }

    public function show(Filiere $filiere)
    {
        $filiere->load('classes');
        return view('filieres.show', compact('filiere'));
    }

    public function edit(Filiere $filiere)
    {
        return view('filieres.edit', compact('filiere'));
    }

    public function update(UpdateFiliereRequest $request, Filiere $filiere)
    {
        $this->service->update($filiere, $request->validated());

        return redirect()->route('filieres.index')
            ->with('success', 'Filière mise à jour avec succès.');
    }

    public function destroy(Filiere $filiere)
    {
        try {
            $this->service->delete($filiere);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('filieres.index')
            ->with('success', 'Filière supprimée avec succès.');
    }
}