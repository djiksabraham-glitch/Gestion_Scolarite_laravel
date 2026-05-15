<?php
namespace App\Services;

use App\Models\Classe;
use App\Exceptions\BusinessException;

class ClasseService
{
    public function create(array $data)
    {
        // règle métier (exemple)
        if (Classe::where('code_classe', $data['code_classe'])->exists()) {
            throw new BusinessException("Code classe déjà utilisé");
        }
        if (Classe::where('nom_classe', $data['nom_classe'])->exists()) {
            throw new BusinessException("Nom classe déjà utilisé");
        }

        return Classe::create($data);
    }

    public function update(Classe $classe, array $data)
    {
        // règle métier
        if (
            Classe::where('code_classe', $data['code_classe'])
            ->where('id_classe', '!=', $classe->id_classe)
            ->exists()
        ) {
            throw new BusinessException("Code classe déjà utilisé");
        }
        if (
            Classe::where('nom_classe', $data['nom_classe'])
            ->where('id_classe', '!=', $classe->id_classe)
            ->exists()
        ) {
            throw new BusinessException("Nom classe déjà utilisé");
        }

        $classe->update($data);
        return $classe;
    }

    public function delete(Classe $classe)
    {
        // règle métier déplacée ici ✔️
        if ($classe->tarifActif()->exists()) {
            throw new BusinessException("Impossible de supprimer une classe avec un tarif actif.");
        }

        return $classe->delete();
    }
}