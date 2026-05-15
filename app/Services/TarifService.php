<?php

namespace App\Services;

use App\Models\Tarif;
use App\Exceptions\BusinessRuleException;

class TarifService
{
    public function create(array $data): Tarif
    {
        // 🔥 unicité métier
        if ($this->existeDeja($data['inscription'], $data['mensualite'])) {
            throw new BusinessRuleException(
                "Un tarif avec ces montants existe déjà."
            );
        }

        return Tarif::create($data);
    }

    public function update(Tarif $tarif, array $data): Tarif
    {
        // 🔥 règles métier
        if (!$tarif->est_modifiable) {
            throw new BusinessRuleException(
                "Ce tarif ne peut plus être modifié."
            );
        }

        if ($this->estUtiliseAvecInscrits($tarif)) {
            throw new BusinessRuleException(
                "Ce tarif est utilisé par des classes avec inscrits."
            );
        }

        if ($this->existeDeja($data['inscription'], $data['mensualite'], $tarif->id_tarif)) {
            throw new BusinessRuleException(
                "Un tarif avec ces montants existe déjà."
            );
        }

        $tarif->update($data);

        return $tarif;
    }

    public function delete(Tarif $tarif): void
    {
        if ($tarif->tarifClasses()->count() > 0) {
            throw new BusinessRuleException(
                "Impossible de supprimer ce tarif car il est rattaché à des classes."
            );
        }

        $tarif->delete();
    }

    // ─── LOGIQUE MÉTIER PRIVÉE ─────────────────

    private function existeDeja(float $inscription, float $mensualite, ?int $excludeId = null): bool
    {
        $query = Tarif::where('inscription', $inscription)
            ->where('mensualite', $mensualite);

        if ($excludeId) {
            $query->where('id_tarif', '!=', $excludeId);
        }

        return $query->exists();
    }

    private function estUtiliseAvecInscrits(Tarif $tarif): bool
    {
        foreach ($tarif->tarifClasses as $tc) {
            if ($tc->classe && $tc->classe->nombre_inscrits > 0) {
                return true;
            }
        }

        return false;
    }
}