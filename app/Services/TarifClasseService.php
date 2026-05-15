<?php
namespace App\Services;

use App\Models\Classe;
use App\Models\Tarif;
use App\Models\TarifClasse;
use App\Exceptions\BusinessRuleException;
use Illuminate\Support\Facades\DB;

class TarifClasseService
{
    public function rattacher(array $data): void
    {
        DB::transaction(function () use ($data) {

            $classe = Classe::findOrFail($data['id_classe']);
            $tarif  = Tarif::findOrFail($data['id_tarif']);

            // 🔥 règle : un tarif actif unique par classe
            $ancien = TarifClasse::where('id_classe', $classe->id_classe)
                ->where('actif', true)
                ->first();

            if ($ancien) {
                $ancien->actif = false;
                $ancien->date_desactivation = now();
                $ancien->save();
            }

            // 🔥 création du nouveau rattachement
            TarifClasse::create([
                'id_classe' => $classe->id_classe,
                'id_tarif' => $tarif->id_tarif,
                'actif' => true,
                'date_attribution' => $data['date_attribution'],
            ]);

            // 🔥 règle métier : si inscrits → tarif bloqué
            if ($classe->nombre_inscrits > 0) {
                $tarif->est_modifiable = false;
                $tarif->save();
            }
        });
    }

    public function delete(TarifClasse $rattachement): void
    {
        // 🔥 règle métier
        if ($rattachement->classe->nombre_inscrits > 0 && $rattachement->actif) {
            throw new BusinessRuleException(
                "Impossible de supprimer le tarif actif d'une classe avec des inscrits."
            );
        }

        $rattachement->delete();
    }
}