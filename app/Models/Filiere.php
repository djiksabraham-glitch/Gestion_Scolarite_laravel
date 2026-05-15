<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'nom_filiere'];

    // ─── Relations ─────────────────────────────
    public function classes()
    {
        return $this->hasMany(Classe::class, 'filiere_id');
    }
}