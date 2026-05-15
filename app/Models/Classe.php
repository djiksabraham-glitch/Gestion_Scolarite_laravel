<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    protected $table = 'classes';
    protected $primaryKey = 'id_classe';
    
    protected $fillable = [
        'nom_classe', 
        'code_classe', 
        'filiere_id', 
        'sous_niveau_id', 
        'annee_academique_id',
        'nombre_inscrits'
    ];

    protected $attributes = [
        'nombre_inscrits' => 0,
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }

    public function sousNiveau()
    {
        return $this->belongsTo(SousNiveau::class, 'sous_niveau_id', 'id_sousNiveau');
    }

    public function niveau()
    {
        return $this->sousNiveau->niveau();
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class, 'annee_academique_id', 'id_annee_ac');
    }

    public function tarifs()
    {
        return $this->belongsToMany(Tarif::class, 'tarif_classe', 'id_classe', 'id_tarif')
                    ->withPivot('actif', 'date_attribution', 'date_desactivation')
                    ->withTimestamps();
    }

    public function tarifActif()
    {
        return $this->belongsToMany(Tarif::class, 'tarif_classe', 'id_classe', 'id_tarif')
                    ->withPivot('actif', 'date_attribution', 'date_desactivation')
                    ->wherePivot('actif', true)
                    ->withTimestamps();
    }

    public function historiqueTarifs()
    {
        return $this->hasMany(TarifClasse::class, 'id_classe')->orderBy('created_at', 'desc');
    }

    // Rattacher un tarif à la classe (désactive l'ancien)
    public function rattacherTarif($tarifId, $dateAttribution = null)
    {
        // Désactiver tous les tarifs actuels
        TarifClasse::where('id_classe', $this->id_classe)
                   ->where('actif', true)
                   ->update([
                       'actif' => false,
                       'date_desactivation' => now()->toDateString()
                   ]);

        // Ajouter le nouveau tarif
        return TarifClasse::create([
            'id_classe' => $this->id_classe,
            'id_tarif' => $tarifId,
            'actif' => true,
            'date_attribution' => $dateAttribution ?? now()->toDateString()
        ]);
    }
}