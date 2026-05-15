<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $table = 'tarifs';
    protected $primaryKey = 'id_tarif';

    protected $fillable = ['inscription', 'mensualite', 'est_modifiable'];

    protected $attributes = [
        'est_modifiable' => true,
    ];

    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'tarif_classe', 'id_tarif', 'id_classe')
            ->withPivot('actif', 'date_attribution', 'date_desactivation')
            ->withTimestamps();
    }

    public function tarifClasses()
    {
        return $this->hasMany(TarifClasse::class, 'id_tarif');
    }
}