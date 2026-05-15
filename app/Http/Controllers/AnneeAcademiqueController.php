<?php

// app/Http/Controllers/AnneeAcademiqueController.php

namespace App\Http\Controllers;

use App\Models\AnneeAcademique;
use Illuminate\Http\Request;
use App\Services\AnneeAcademiqueService;
use App\Http\Requests\StoreAnneeAcademiqueRequest;
use App\Http\Requests\UpdateAnneeAcademiqueRequest;
use App\Exceptions\BusinessRuleException;

class AnneeAcademiqueController extends Controller
{
    public function __construct(
        private AnneeAcademiqueService $service
    ) {}

    public function index()
    {
        $annees = AnneeAcademique::withCount('classes')->latest()->paginate(10);
        return view('annees-academiques.index', compact('annees'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('annees-academiques.create'); // Vue pour le formulaire
    }


public function store(StoreAnneeAcademiqueRequest $request)
{
    try {
        // Préparer les données avec les dates
        $data = $request->validated();
        $data['date_debut'] = $request->input('date_debut');
        $data['date_fin'] = $request->input('date_fin');
        $data['statut'] = AnneeAcademique::STATUT_BROUILLON;
        
        $this->service->create($data);

        return redirect()->route('annees-academiques.index')
            ->with('success', 'Année académique créée avec succès.');
            
    } catch (\InvalidArgumentException $e) {
        // Message personnalisé pour l'utilisateur
        return back()
            ->withInput()
            ->with('error', $e->getMessage());
            
    } catch (\Exception $e) {
        return back()
            ->withInput()
            ->with('error', 'Une erreur est survenue lors de la création de l\'année académique.');
    }
}

    public function update(UpdateAnneeAcademiqueRequest $request, $id_annee_ac)
    {
        $annee = AnneeAcademique::findOrFail($id_annee_ac);

        try {
            $this->service->update($annee, $request->validated());
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('annees-academiques.index')
            ->with('success', 'Année académique mise à jour avec succès.');
    }

    public function destroy($id_annee_ac)
    {
        $annee = AnneeAcademique::findOrFail($id_annee_ac);

        try {
            $this->service->delete($annee);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('annees-academiques.index')
            ->with('success', 'Année académique supprimée avec succès.');
    }
    
    /**
     * Afficher le formulaire d'édition
     */
    public function edit($id_annee_ac)
    {
        $annee = AnneeAcademique::findOrFail($id_annee_ac);
        return view('annees-academiques.edit', compact('annee'));
    }
    

/**
 * Changer le statut (action unique)
 */
public function changerStatut($id_annee_ac)
{
    $annee = AnneeAcademique::findOrFail($id_annee_ac);
    
    try {
        $this->service->passerAuStatutSuivant($annee);
        
        return redirect()->route('annees-academiques.index')
            ->with('success', "Statut changé avec succès : {$annee->statut}");
            
    } catch (BusinessRuleException $e) {
        return back()->with('error', $e->getMessage());
    }
}

/**
 * Publier l'année (brouillon → publié)
 */
public function publier($id_annee_ac)
{
    $annee = AnneeAcademique::findOrFail($id_annee_ac);
    
    try {
        $this->service->publier($annee);
        
        return redirect()->route('annees-academiques.index')
            ->with('success', "L'année académique a été publiée avec succès.");
            
    } catch (BusinessRuleException $e) {
        return back()->with('error', $e->getMessage());
    }
}

/**
 * Ouvrir les inscriptions (publié → ouverture_inscription)
 */
public function ouvrirInscriptions($id_annee_ac)
{
    $annee = AnneeAcademique::findOrFail($id_annee_ac);
    
    try {
        $this->service->ouvrirInscriptions($annee);
        
        return redirect()->route('annees-academiques.index')
            ->with('success', "Les inscriptions sont maintenant ouvertes.");
            
    } catch (BusinessRuleException $e) {
        return back()->with('error', $e->getMessage());
    }
}

/**
 * Fermer les inscriptions (ouverture_inscription → fermeture_inscription)
 */
public function fermerInscriptions($id_annee_ac)
{
    $annee = AnneeAcademique::findOrFail($id_annee_ac);
    
    try {
        $this->service->fermerInscriptions($annee);
        
        return redirect()->route('annees-academiques.index')
            ->with('success', "Les inscriptions sont maintenant fermées.");
            
    } catch (BusinessRuleException $e) {
        return back()->with('error', $e->getMessage());
    }
}

/**
 * Clôturer l'année (fermeture_inscription → cloturee)
 */
public function cloturer($id_annee_ac)
{
    $annee = AnneeAcademique::findOrFail($id_annee_ac);
    
    try {
        $this->service->cloturer($annee);
        
        return redirect()->route('annees-academiques.index')
            ->with('success', "L'année académique a été clôturée.");
            
    } catch (BusinessRuleException $e) {
        return back()->with('error', $e->getMessage());
    }
}
}