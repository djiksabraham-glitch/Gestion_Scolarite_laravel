<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    use HasFactory;

    protected $table = 'niveaux';
    protected $primaryKey = 'id_niveau';

    protected $fillable = ['nom_niveau'];

    public function sousNiveaux()
    {
        return $this->hasMany(SousNiveau::class, 'niveau_id', 'id_niveau');
    }
}