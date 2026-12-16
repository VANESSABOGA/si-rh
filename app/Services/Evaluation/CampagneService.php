<?php

namespace App\Services\Evaluation;

use App\Models\Evaluation\Campagne;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Cycle de vie d'une campagne : préparation → ouverte → clôturée.
 * L'ouverture exige des référentiels valides (RG-01, RG-02…) et fige leur copie (RG-03).
 * À l'ouverture, une fiche est créée pour chaque collaborateur, avec les objectifs imposés (RG-20).
 */
class CampagneService
{
    public function __construct(private ReferentielService $referentiels, private FicheService $fiches)
    {
    }

    public function ouvrir(Campagne $campagne, User $par): Campagne
    {
        if ($campagne->statut !== Campagne::PREPARATION) {
            throw ValidationException::withMessages(['campagne' => "Seule une campagne en préparation peut être ouverte."]);
        }

        $deja = Campagne::where('exercice', $campagne->exercice)
            ->where('statut', Campagne::OUVERTE)
            ->where('id', '!=', $campagne->id)
            ->exists();
        if ($deja) {
            throw ValidationException::withMessages(['campagne' => "Une campagne est déjà ouverte pour l'exercice {$campagne->exercice}."]);
        }

        $erreurs = collect($this->referentiels->controles($campagne->exercice))->reject(fn ($c) => $c['ok']);
        if ($erreurs->isNotEmpty()) {
            throw ValidationException::withMessages([
                'campagne' => $erreurs->map(fn ($c) => "{$c['code']} — {$c['libelle']} ({$c['detail']})")->all(),
            ]);
        }

        return DB::transaction(function () use ($campagne, $par) {
            $campagne->update([
                'statut'      => Campagne::OUVERTE,
                'referentiel' => $this->referentiels->copieFigee($campagne->exercice),
                'ouverte_le'  => now(),
                'ouverte_par' => $par->id,
            ]);

            $this->fiches->genererFiches($campagne->refresh(), $par);

            return $campagne;
        });
    }

    public function cloturer(Campagne $campagne, User $par): Campagne
    {
        if ($campagne->statut !== Campagne::OUVERTE) {
            throw ValidationException::withMessages(['campagne' => 'Seule une campagne ouverte peut être clôturée.']);
        }

        $campagne->update([
            'statut'       => Campagne::CLOTUREE,
            'cloturee_le'  => now(),
            'cloturee_par' => $par->id,
        ]);

        return $campagne->refresh();
    }
}
