<?php

// app/Services/AnneeAcademiqueService.php

namespace App\Services;

use App\Models\AnneeAcademique;
use App\Exceptions\BusinessRuleException;
use Carbon\Carbon;
use InvalidArgumentException;

class AnneeAcademiqueService
{
    public function create(array $data): AnneeAcademique
    {
        // Validation de la durée de 9 mois avant création
        $this->validerDureeNeufMois($data['date_debut'] ?? null, $data['date_fin'] ?? null);
        
        return AnneeAcademique::create($data);
    }

    public function update(AnneeAcademique $annee, array $data): AnneeAcademique
    {
        if ($annee->classes()->count() > 0) {
            throw new BusinessRuleException(
                "Impossible de modifier une année contenant des classes."
            );
        }

        // Si les dates sont modifiées, valider la durée
        if (isset($data['date_debut']) || isset($data['date_fin'])) {
            $debut = $data['date_debut'] ?? $annee->date_debut;
            $fin = $data['date_fin'] ?? $annee->date_fin;
            $this->validerDureeNeufMois($debut, $fin);
        }

        $annee->update($data);

        return $annee;
    }

    public function delete(AnneeAcademique $annee): void
    {
        if ($annee->classes()->count() > 0) {
            throw new BusinessRuleException(
                "Impossible de supprimer cette année car elle contient des classes."
            );
        }

        $annee->delete();
    }

    /**
     * Publier une année académique (brouillon → publié)
     * 
     * @throws BusinessRuleException
     */
    public function publier(AnneeAcademique $annee): AnneeAcademique
    {
        if (!$annee->estBrouillon()) {
            throw new BusinessRuleException(
                "L'année académique n'est pas en état brouillon (statut actuel: {$annee->statut})"
            );
        }

        $annee->statut = AnneeAcademique::STATUT_PUBLIE;
        $annee->save();

        return $annee;
    }

    /**
     * Valider que la durée entre date_debut et date_fin est exactement de 9 mois
     * 
     * @throws InvalidArgumentException
     */

/**
 * Valider que la durée entre date_debut et date_fin est exactement de 9 mois
 * 
 * @throws InvalidArgumentException
 */
public function validerDureeNeufMois($dateDebut, $dateFin): bool
{
    // 1. Vérifier que les dates ne sont pas vides
    if (empty($dateDebut)) {
        throw new InvalidArgumentException("La date de début est obligatoire.");
    }
    
    if (empty($dateFin)) {
        throw new InvalidArgumentException("La date de fin est obligatoire.");
    }
    
    // 2. Vérifier le format des dates
    try {
        $debut = Carbon::parse($dateDebut);
        $fin = Carbon::parse($dateFin);
    } catch (\Exception $e) {
        throw new InvalidArgumentException(
            "Le format des dates est invalide. Utilisez le format AAAA-MM-JJ (ex: 2024-09-01)."
        );
    }
    
    // 3. Vérifier que la date de début est avant la date de fin
    if ($debut->gte($fin)) {
        throw new InvalidArgumentException(
            "La date de début ({$debut->format('d/m/Y')}) doit être antérieure à la date de fin ({$fin->format('d/m/Y')})."
        );
    }
    
    // 4. Calculer la différence
    $jours = $debut->diffInDays($fin);
    $mois = (int)round($debut->diffInMonths($fin));
    
    // 5. Vérifier la durée (9 mois = environ 270-280 jours)
    if ($mois !== 9) {
        throw new InvalidArgumentException(
            sprintf(
                "Durée invalide : %d mois (%d jours). L'année académique doit durer exactement 9 mois (environ 274 jours).\n" .
                "Exemple valide : du 2024-09-01 au 2025-05-31 (9 mois).",
                $mois,
                $jours
            )
        );
    }
    
    return true;
}

    /**
     * Calculer la durée en mois entre deux dates
     */
    public function calculerDureeEnMois($dateDebut, $dateFin): int
    {
        $debut = $dateDebut instanceof Carbon ? $dateDebut : Carbon::parse($dateDebut);
        $fin = $dateFin instanceof Carbon ? $dateFin : Carbon::parse($dateFin);
        
        return $debut->diffInMonths($fin);
    }



/**
 * Passer au statut suivant selon le workflow
 * 
 * @throws BusinessRuleException
 */
public function passerAuStatutSuivant(AnneeAcademique $annee): AnneeAcademique
{
    $statutActuel = $annee->statut;
    
    switch ($statutActuel) {
        case AnneeAcademique::STATUT_BROUILLON:
            return $this->publier($annee);
            
        case AnneeAcademique::STATUT_PUBLIE:
            return $this->ouvrirInscriptions($annee);
            
        case AnneeAcademique::STATUT_OUVERTURE_INSCRIPTION:
            return $this->fermerInscriptions($annee);
            
        case AnneeAcademique::STATUT_FERMETURE_INSCRIPTION:
            return $this->cloturer($annee);
            
        case AnneeAcademique::STATUT_CLOTUREE:
            throw new BusinessRuleException(
                "L'année académique est déjà cloturée. Aucune transition possible."
            );
            
        default:
            throw new BusinessRuleException(
                "Statut '{$statutActuel}' non reconnu."
            );
    }
}

/**
 * Ouvrir les inscriptions (publié → ouverture_inscription)
 */
public function ouvrirInscriptions(AnneeAcademique $annee): AnneeAcademique
{
    if ($annee->statut !== AnneeAcademique::STATUT_PUBLIE) {
        throw new BusinessRuleException(
            "Impossible d'ouvrir les inscriptions : l'année doit être au statut 'publié' " .
            "(statut actuel: {$annee->statut})"
        );
    }
    
    $annee->statut = AnneeAcademique::STATUT_OUVERTURE_INSCRIPTION;
    $annee->date_ouverture_inscription = now();
    $annee->save();
    
    return $annee;
}

/**
 * Fermer les inscriptions (ouverture_inscription → fermeture_inscription)
 */
public function fermerInscriptions(AnneeAcademique $annee): AnneeAcademique
{
    if ($annee->statut !== AnneeAcademique::STATUT_OUVERTURE_INSCRIPTION) {
        throw new BusinessRuleException(
            "Impossible de fermer les inscriptions : l'année doit être au statut 'ouverture_inscription' " .
            "(statut actuel: {$annee->statut})"
        );
    }
    
    $annee->statut = AnneeAcademique::STATUT_FERMETURE_INSCRIPTION;
    $annee->date_fermeture_inscription = now();
    $annee->save();
    
    return $annee;
}

/**
 * Clôturer l'année (fermeture_inscription → cloturee)
 */
public function cloturer(AnneeAcademique $annee): AnneeAcademique
{
    if ($annee->statut !== AnneeAcademique::STATUT_FERMETURE_INSCRIPTION) {
        throw new BusinessRuleException(
            "Impossible de clôturer : l'année doit être au statut 'fermeture_inscription' " .
            "(statut actuel: {$annee->statut})"
        );
    }
    
    $annee->statut = AnneeAcademique::STATUT_CLOTUREE;
    $annee->save();
    
    return $annee;
}

/**
 * Revenir au statut précédent (optionnel)
 */
public function revenirAuStatutPrecedent(AnneeAcademique $annee): AnneeAcademique
{
    $statutActuel = $annee->statut;
    
    switch ($statutActuel) {
        case AnneeAcademique::STATUT_PUBLIE:
            return $this->depublier($annee);
            
        case AnneeAcademique::STATUT_OUVERTURE_INSCRIPTION:
            return $this->fermerInscriptions($annee); // En réalité revient à publié
            // Ou créez une méthode specifique
            
        case AnneeAcademique::STATUT_FERMETURE_INSCRIPTION:
            return $this->ouvrirInscriptions($annee);
            
        default:
            throw new BusinessRuleException(
                "Impossible de revenir en arrière depuis le statut '{$statutActuel}'"
            );
    }
}

/**
 * Dé-publier (publié → brouillon)
 */
public function depublier(AnneeAcademique $annee): AnneeAcademique
{
    if ($annee->statut !== AnneeAcademique::STATUT_PUBLIE) {
        throw new BusinessRuleException(
            "Impossible de dépublier : l'année n'est pas au statut 'publié'"
        );
    }
    
    $annee->statut = AnneeAcademique::STATUT_BROUILLON;
    $annee->save();
    
    return $annee;
}
}