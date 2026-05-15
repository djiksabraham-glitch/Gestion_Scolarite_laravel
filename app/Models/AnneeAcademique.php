<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnneeAcademique extends Model
{
    use HasFactory;

    protected $table = 'annee_academiques';
    protected $primaryKey = 'id_annee_ac';

    // ─── Statuts ───────────────────────────────
    const STATUT_BROUILLON             = 'brouillon';
    const STATUT_PUBLIE                = 'publie';
    const STATUT_OUVERTURE_INSCRIPTION = 'ouverture_inscription';
    const STATUT_FERMETURE_INSCRIPTION = 'fermeture_inscription';
    const STATUT_CLOTUREE              = 'cloturee';

    protected $fillable = [
        'annee_ac',
        'statut',
        'date_debut',
        'date_fin',
        'date_ouverture_inscription',
        'date_fermeture_inscription',
    ];

    protected $attributes = [
        'statut' => self::STATUT_BROUILLON,
    ];

    protected $casts = [
        'date_debut'                 => 'date',
        'date_fin'                   => 'date',
        'date_ouverture_inscription' => 'date',
        'date_fermeture_inscription' => 'date',
    ];

    // ─── Relations ─────────────────────────────
    public function classes()
    {
        return $this->hasMany(Classe::class, 'annee_academique_id', 'id_annee_ac');
    }

    // ─── Scopes (optionnel mais propre) ────────
    public function scopeBrouillon($query)
    {
        return $query->where('statut', self::STATUT_BROUILLON);
    }

    public function scopePublie($query)
    {
        return $query->where('statut', self::STATUT_PUBLIE);
    }

    public function scopeCloturee($query)
    {
        return $query->where('statut', self::STATUT_CLOTUREE);
    }

    // ─── Helpers simples (SANS logique métier) ─

    public function estBrouillon(): bool
    {
        return $this->statut === self::STATUT_BROUILLON;
    }

    public function estPublie(): bool
    {
        return $this->statut === self::STATUT_PUBLIE;
    }

    public function estCloturee(): bool
    {
        return $this->statut === self::STATUT_CLOTUREE;
    }

    public function estLectureSeule(): bool
    {
        return $this->estCloturee();
    }
// app/Models/AnneeAcademique.php (ajoutez à la fin de la classe)

    // ─── Logique métier pour les tests ─────────────────
    
    /**
     * Publier l'année académique (brouillon → publié)
     * 
     * @throws Exception
     */
    public function publier(): void
    {
        if (!$this->estBrouillon()) {
            throw new \Exception("L'année académique n'est pas en état brouillon (statut actuel: {$this->statut})");
        }
        
        $this->statut = self::STATUT_PUBLIE;
        $this->save();
    }
    
    /**
     * Calculer la durée en mois entre date_debut et date_fin
     */
    public function getDureeEnMois(): int
    {
        if (!$this->date_debut || !$this->date_fin) {
            return 0;
        }
        
        $debut = $this->date_debut instanceof \DateTime ? $this->date_debut : new \DateTime($this->date_debut);
        $fin = $this->date_fin instanceof \DateTime ? $this->date_fin : new \DateTime($this->date_fin);
        
        $interval = $debut->diff($fin);
        
        // Calcul précis en mois
        $mois = $interval->m + ($interval->y * 12);
        
        // Ajustement pour les jours (si on est à la fin du mois)
        if ($interval->d > 0 && $fin->format('d') === $fin->format('t')) {
            $mois++;
        }
        
        return $mois;
    }
    
    /**
     * Vérifier si la durée est exactement de 9 mois
     */
    public function estDureeNeufMois(): bool
    {
        return $this->getDureeEnMois() === 9;
    }
    
    /**
     * Valider que la durée est de 9 mois (lève une exception sinon)
     * 
     * @throws InvalidArgumentException
     */
    public function validerDureeNeufMois(): bool
    {
        if (!$this->estDureeNeufMois()) {
            throw new \InvalidArgumentException(
                "La durée de l'année académique doit être exactement de 9 mois ({$this->getDureeEnMois()} mois fournis)"
            );
        }
        
        return true;
    }
}


