<?php

namespace App\Services;

use App\Models\Niveau;
use App\Exceptions\BusinessRuleException;

class NiveauService
{
    public function create(array $data): Niveau
    {
        return Niveau::create($data);
    }

    public function update(Niveau $niveau, array $data): Niveau
    {
        $niveau->update($data);

        return $niveau;
    }

    public function delete(Niveau $niveau): void
    {
        // 🔥 RÈGLE MÉTIER
        if ($niveau->sousNiveaux()->count() > 0) {
            throw new BusinessRuleException(
                "Impossible de supprimer ce niveau car il contient des sous-niveaux."
            );
        }

        $niveau->delete();
    }
}