<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousNiveau extends Model
{
    use HasFactory;

    protected $table = 'sous_niveaux';
    protected $primaryKey = 'id_sousNiveau';

    protected $fillable = ['nom_sousNiveau', 'niveau_id'];

    public function niveau()
    {
        return $this->belongsTo(Niveau::class, 'niveau_id', 'id_niveau');
    }

    public function classes()
    {
        return $this->hasMany(Classe::class, 'sous_niveau_id', 'id_sousNiveau');
    }
}