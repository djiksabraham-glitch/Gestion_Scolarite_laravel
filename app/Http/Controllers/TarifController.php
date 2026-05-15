<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use App\Services\TarifService;
use App\Http\Requests\StoreTarifRequest;
use App\Http\Requests\UpdateTarifRequest;
use App\Exceptions\BusinessRuleException;

class TarifController extends Controller
{
    public function __construct(
        private TarifService $service
    ) {}

    public function index()
    {
        $tarifs = Tarif::withCount('tarifClasses')->latest()->paginate(10);
        return view('tarifs.index', compact('tarifs'));
    }

    public function create()
    {
        return view('tarifs.create');
    }

    public function store(StoreTarifRequest $request)
    {
        try {
            $this->service->create($request->validated());
        } catch (BusinessRuleException $e) {
            return back()->withErrors(['inscription' => $e->getMessage()])->withInput();
        }

        return redirect()->route('tarifs.index')
            ->with('success', 'Tarif créé avec succès.');
    }

    public function show(Tarif $tarif)
    {
        $tarif->load('tarifClasses.classe');
        return view('tarifs.show', compact('tarif'));
    }

    public function edit(Tarif $tarif)
    {
        return view('tarifs.edit', compact('tarif'));
    }

    public function update(UpdateTarifRequest $request, Tarif $tarif)
    {
        try {
            $this->service->update($tarif, $request->validated());
        } catch (BusinessRuleException $e) {
            return back()->withErrors(['inscription' => $e->getMessage()])->withInput();
        }

        return redirect()->route('tarifs.index')
            ->with('success', 'Tarif mis à jour avec succès.');
    }

    public function destroy(Tarif $tarif)
    {
        try {
            $this->service->delete($tarif);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('tarifs.index')
            ->with('success', 'Tarif supprimé avec succès.');
    }
}