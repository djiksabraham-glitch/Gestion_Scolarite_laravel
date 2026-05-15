<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifClasse extends Model
{
    protected $table = 'tarif_classe';

    protected $fillable = [
        'id_classe',
        'id_tarif',
        'actif',
        'date_attribution',
        'date_desactivation'
    ];

    protected $casts = [
        'actif' => 'boolean',
        'date_attribution' => 'date',
        'date_desactivation' => 'date',
    ];

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'id_classe', 'id_classe');
    }

    public function tarif()
    {
        return $this->belongsTo(Tarif::class, 'id_tarif', 'id_tarif');
    }
}