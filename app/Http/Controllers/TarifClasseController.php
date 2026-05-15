<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Tarif;
use App\Models\TarifClasse;
use App\Services\TarifClasseService;
use App\Http\Requests\StoreTarifClasseRequest;
use App\Exceptions\BusinessRuleException;

class TarifClasseController extends Controller
{
    public function __construct(
        private TarifClasseService $service
    ) {}

    public function index()
    {
        $rattachements = TarifClasse::with(['classe', 'tarif'])
            ->latest()
            ->paginate(15);

        return view('tarif-classe.index', compact('rattachements'));
    }

    public function create()
    {
        $classes = Classe::with(['filiere', 'sousNiveau.niveau'])->get();
        $tarifs = Tarif::where('est_modifiable', true)->get();

        return view('tarif-classe.create', compact('classes', 'tarifs'));
    }

    public function store(StoreTarifClasseRequest $request)
    {
        try {
            $this->service->rattacher($request->validated());
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('tarif-classe.index')
            ->with('success', 'Tarif rattaché avec succès.');
    }

    public function show($id)
    {
        $rattachement = TarifClasse::with(['classe', 'tarif'])->findOrFail($id);
        return view('tarif-classe.show', compact('rattachement'));
    }

    public function destroy($id)
    {
        $rattachement = TarifClasse::findOrFail($id);

        try {
            $this->service->delete($rattachement);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('tarif-classe.index')
            ->with('success', 'Rattachement supprimé.');
    }

    public function historique(Classe $classe)
    {
        $historique = $classe->historiqueTarifs()->with('tarif')->get();

        return view('tarif-classe.historique', compact('classe', 'historique'));
    }
}