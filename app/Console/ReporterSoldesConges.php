<?php

namespace App\Console\Commands;

use App\Models\Agent;
use App\Models\SoldeConge;
use App\Models\TypeConge;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReporterSoldesConges extends Command
{
    protected $signature   = 'conges:reporter-soldes {--annee=}';
    protected $description = 'Reporte automatiquement les soldes de congés non utilisés au 1er janvier.';

    public function handle(): int
    {
        $anneeNouvelle = (int) ($this->option('annee') ?? now()->year);
        $anneePrec     = $anneeNouvelle - 1;

        $this->info("Report des soldes {$anneePrec} → {$anneeNouvelle}");

        $typesAvecSolde = TypeConge::whereNotNull('nb_jours_par_an')
            ->where('actif', true)
            ->get();

        $agents = Agent::where('statut', 'actif')->get();
        $count  = 0;

        DB::transaction(function () use ($agents, $typesAvecSolde, $anneeNouvelle, $anneePrec, &$count) {
            foreach ($agents as $agent) {
                foreach ($typesAvecSolde as $type) {

                    $soldePrec = SoldeConge::where([
                        'agent_id'      => $agent->id,
                        'type_conge_id' => $type->id,
                        'annee'         => $anneePrec,
                    ])->first();

                    $reporte = $soldePrec?->solde_restant ?? 0;

                    SoldeConge::updateOrCreate(
                        [
                            'agent_id'      => $agent->id,
                            'type_conge_id' => $type->id,
                            'annee'         => $anneeNouvelle,
                        ],
                        [
                            'solde_initial' => $type->nb_jours_par_an,
                            'solde_utilise' => 0,
                            'solde_reporte' => $reporte,
                        ]
                    );

                    $count++;
                }
            }
        });

        $this->info("✅ {$count} soldes reportés.");

        return self::SUCCESS;
    }
}
