<?php

namespace App\Console\Commands;

use App\Models\Evaluation\Campagne;
use App\Services\Evaluation\EvaluationService;
use Illuminate\Console\Command;

/**
 * Étape 5 du workflow : à la date d'ouverture de l'évaluation, les fiches aux objectifs
 * validés passent en autoévaluation. Lancée chaque matin par le planificateur ; une fiche
 * validée en retard est reprise le lendemain.
 */
class OuvrirEvaluations extends Command
{
    protected $signature = 'evaluations:ouvrir-evaluation';

    protected $description = "Ouvre l'autoévaluation des fiches aux objectifs validés quand la date d'ouverture de l'évaluation est atteinte";

    public function handle(EvaluationService $service): int
    {
        $campagnes = Campagne::where('statut', Campagne::OUVERTE)->whereDate('date_ouverture_eval', '<=', today())->get();

        foreach ($campagnes as $campagne) {
            $n = $service->ouvrirEvaluation($campagne);
            $this->info("{$campagne->libelle} : {$n} fiche(s) passée(s) en autoévaluation.");
        }

        if ($campagnes->isEmpty()) {
            $this->info("Aucune campagne dont l'évaluation doit s'ouvrir aujourd'hui.");
        }

        return self::SUCCESS;
    }
}
