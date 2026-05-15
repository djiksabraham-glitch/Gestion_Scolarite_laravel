<?php

namespace App\Services;

use App\Models\SousNiveau;
use App\Exceptions\BusinessRuleException;

class SousNiveauService
{
    public function create(array $data): SousNiveau
    {
        return SousNiveau::create($data);
    }

    public function update(SousNiveau $sousNiveau, array $data): SousNiveau
    {
        $sousNiveau->update($data);

        return $sousNiveau;
    }

    public function delete(SousNiveau $sousNiveau): void
    {
        // 🔥 RÈGLE MÉTIER IMPORTANTE
        if ($sousNiveau->classes()->count() > 0) {
            throw new BusinessRuleException(
                "Impossible de supprimer ce sous-niveau car il contient des classes."
            );
        }

        $sousNiveau->delete();
    }
}