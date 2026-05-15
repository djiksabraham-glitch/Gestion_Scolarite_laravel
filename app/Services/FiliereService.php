<?php
namespace App\Services;

use App\Models\Filiere;
use App\Exceptions\BusinessRuleException;

class FiliereService
{
    public function create(array $data): Filiere
    {
        return Filiere::create($data);
    }

    public function update(Filiere $filiere, array $data): Filiere
    {
        $filiere->update($data);

        return $filiere;
    }

    public function delete(Filiere $filiere): void
    {
        // 🔥 RÈGLE MÉTIER IMPORTANTE
        if ($filiere->classes()->count() > 0) {
            throw new BusinessRuleException(
                "Impossible de supprimer cette filière car elle contient des classes."
            );
        }

        $filiere->delete();
    }
}