<?php

namespace App\Services;

use App\Enums\StatutDemandeConge;
use App\Enums\StatutDemandeRh;
use App\Models\Agent;
use App\Models\Contrat;
use App\Models\DemandeConge;
use App\Models\DemandeRh;
use App\Models\SoldeConge;
use App\Models\TypeConge;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Indicateurs du tableau de bord RH.
 */
class TableauBordRhService
{
    /** Statuts d'agent signifiant que la personne a quitté l'entreprise. */
    public const STATUTS_SORTIE = ['inactif', 'Inactif', 'sorti', 'Sorti', 'Démissionnaire', 'Licencié', 'Retraité'];

    public function __construct(private DemandeCongePdfService $conges)
    {
    }

    public function donnees(): array
    {
        $agents   = $this->agentsEnPoste()->get(['id', 'nom', 'prenom', 'matricule', 'sexe', 'date_naissance', 'verifier', 'first_connexion', 'created_at']);
        $effectif = $agents->count();
        $embauches = $this->datesEmbauche();

        return [
            'effectif'          => $effectif,
            'demographie'       => $this->demographie($agents),
            'pyramideAges'      => $this->pyramideAges($agents),
            'typesContrat'      => $this->typesContrat(),
            'anniversaires'     => $this->anniversairesDuMois($agents),
            'jubiles'           => $this->anniversairesEntree($agents, $embauches),
            'onboarding'        => $this->onboardingEnCours($agents),
            'soldesEleves'      => $this->soldesLesPlusEleves(8),
            'demandesRhParType' => $this->demandesRhParType(),
            'absentsAujourdhui' => $this->absentsAujourdhui(),
            'congesAValider'    => $this->congesAValider(),
            'nbCongesAValider'  => DemandeConge::where('statut', StatutDemandeConge::VALIDEE_N1->value)->count(),
            'nbCongesAttenteN1' => DemandeConge::where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)->count(),
            'demandesRh'        => $this->demandesRhEnCours(),
            'contratsEcheance'  => $this->contratsArrivantAEcheance(60),
            'tauxAbsence'       => $this->tauxAbsence30Jours($effectif),
            'masseSalariale'    => $this->masseSalariale(),
            'joursCongeMois'    => $this->joursCongeSurPeriode(now()->startOfMonth(), now()->endOfMonth()),
            'graphDemandesMois' => $this->demandesParMois(12),
            'graphTypes'        => $this->joursParTypeAnnee(),
            'graphDirections'   => $this->effectifParDirection(),
        ];
    }

    // ------------------------------------------------------------------
    //  Effectif
    // ------------------------------------------------------------------

    public function agentsEnPoste(): Builder
    {
        return Agent::query()->where(function (Builder $q) {
            $q->whereNull('statut')->orWhereNotIn('statut', self::STATUTS_SORTIE);
        });
    }

    private function effectifParDirection(): array
    {
        return $this->agentsEnPoste()
            ->with('affectationActuelle.direction:id,libelle')
            ->get(['id'])
            ->groupBy(fn (Agent $a) => $a->affectationActuelle?->direction?->libelle ?? 'Non affecté')
            ->map->count()
            ->sortDesc()
            ->all();
    }

    /** Femmes / hommes et âge moyen de l'effectif en poste. */
    private function demographie(Collection $agents): array
    {
        $ages = $agents->filter(fn ($a) => $a->date_naissance)
            ->map(fn ($a) => Carbon::parse($a->date_naissance)->age);

        $sexe = fn ($a) => strtoupper(mb_substr(trim((string) $a->sexe), 0, 1));

        return [
            'femmes'    => $agents->filter(fn ($a) => $sexe($a) === 'F')->count(),
            'hommes'    => $agents->filter(fn ($a) => $sexe($a) === 'M' || $sexe($a) === 'H')->count(),
            'age_moyen' => $ages->isNotEmpty() ? round($ages->avg(), 1) : null,
        ];
    }

    /** Pyramide des âges : effectif par tranche et par sexe. */
    private function pyramideAges(Collection $agents): array
    {
        $tranches = ['Moins de 25 ans' => [0, 24], '25 – 34 ans' => [25, 34], '35 – 44 ans' => [35, 44], '45 – 54 ans' => [45, 54], '55 ans et plus' => [55, 200]];
        $resultat = ['libelles' => array_keys($tranches), 'femmes' => [], 'hommes' => [], 'non_renseigne' => 0];

        foreach ($tranches as [$min, $max]) {
            $dans = $agents->filter(function ($a) use ($min, $max) {
                if (! $a->date_naissance) {
                    return false;
                }
                $age = Carbon::parse($a->date_naissance)->age;

                return $age >= $min && $age <= $max;
            });
            $resultat['femmes'][] = $dans->filter(fn ($a) => strtoupper(mb_substr((string) $a->sexe, 0, 1)) === 'F')->count();
            $resultat['hommes'][] = $dans->reject(fn ($a) => strtoupper(mb_substr((string) $a->sexe, 0, 1)) === 'F')->count();
        }

        $resultat['non_renseigne'] = $agents->whereNull('date_naissance')->count();

        return $resultat;
    }

    /** Contrats actifs par type (agents en poste). */
    private function typesContrat(): array
    {
        $parType = Contrat::query()
            ->where('statut', 'actif')
            ->whereHas('agent', fn (Builder $q) => $q->where(fn ($s) => $s->whereNull('statut')->orWhereNotIn('statut', self::STATUTS_SORTIE)))
            ->get(['agent_id', 'type_contrat'])
            ->unique('agent_id')
            ->groupBy(function ($c) {
                $type = trim(str_replace('_', ' ', (string) $c->type_contrat));

                return in_array(strtoupper($type), ['CDI', 'CDD'], true) ? strtoupper($type) : (\Illuminate\Support\Str::ucfirst(mb_strtolower($type)) ?: 'Non précisé');
            })
            ->map->count()
            ->sortDesc()
            ->all();

        $sansContrat = $this->agentsEnPoste()->whereDoesntHave('contrats', fn (Builder $q) => $q->where('statut', 'actif'))->count();
        if ($sansContrat > 0) {
            $parType['Sans contrat actif'] = $sansContrat;
        }

        return $parType;
    }

    /** Date d'embauche de chaque agent = début de son premier contrat. */
    private function datesEmbauche(): Collection
    {
        return Contrat::query()
            ->selectRaw('agent_id, MIN(date_debut) as embauche')
            ->whereNotNull('date_debut')
            ->groupBy('agent_id')
            ->pluck('embauche', 'agent_id');
    }

    /** Anniversaires de naissance du mois en cours. */
    private function anniversairesDuMois(Collection $agents): Collection
    {
        return $agents
            ->filter(fn ($a) => $a->date_naissance && Carbon::parse($a->date_naissance)->month === now()->month)
            ->map(function ($a) {
                $naissance = Carbon::parse($a->date_naissance);
                $a->setAttribute('jour', $naissance->day);
                $a->setAttribute('age_atteint', now()->year - $naissance->year);
                $a->setAttribute('aujourdhui', $naissance->day === now()->day);
                $a->setAttribute('passe', $naissance->day < now()->day);

                return $a;
            })
            ->sortBy('jour')
            ->values();
    }

    /** Anniversaires d'entrée du mois (1, 5, 10, 15… ans d'ancienneté). */
    private function anniversairesEntree(Collection $agents, Collection $embauches): Collection
    {
        return $agents
            ->filter(function ($a) use ($embauches) {
                $date = $embauches->get($a->id);
                if (! $date) {
                    return false;
                }
                $date  = Carbon::parse($date);
                $annees = now()->year - $date->year;

                return $date->month === now()->month && $annees >= 1 && ($annees === 1 || $annees % 5 === 0);
            })
            ->map(function ($a) use ($embauches) {
                $date = Carbon::parse($embauches->get($a->id));
                $a->setAttribute('jour', $date->day);
                $a->setAttribute('annees', now()->year - $date->year);
                $a->setAttribute('date_embauche', $date);

                return $a;
            })
            ->sortBy('jour')
            ->values();
    }

    /** Agents n'ayant pas terminé leur parcours d'arrivée (profil + code de déontologie). */
    private function onboardingEnCours(Collection $agents): array
    {
        $enCours = $agents->filter(fn ($a) => ! $a->verifier)->sortBy('created_at')->values();

        return [
            'total'          => $enCours->count(),
            'jamais_connect' => $enCours->filter(fn ($a) => ! $a->first_connexion)->count(),
            'liste'          => $enCours->take(8),
        ];
    }

    // ------------------------------------------------------------------
    //  Congés
    // ------------------------------------------------------------------

    /** Agents ayant le plus de jours de congé payé restants (année en cours). */
    private function soldesLesPlusEleves(int $limite): Collection
    {
        $typeCp = TypeConge::where('code', TypeConge::CP)->value('id');

        return SoldeConge::query()
            ->where('annee', now()->year)
            ->when($typeCp, fn (Builder $q) => $q->where('type_conge_id', $typeCp))
            ->whereHas('employe', fn (Builder $q) => $q->where(fn ($s) => $s->whereNull('statut')->orWhereNotIn('statut', self::STATUTS_SORTIE)))
            ->with('employe:id,nom,prenom,matricule')
            ->get()
            ->sortByDesc(fn (SoldeConge $s) => $s->solde_restant)
            ->filter(fn (SoldeConge $s) => $s->solde_restant > 0)
            ->take($limite)
            ->values();
    }

    private function absentsAujourdhui(): Collection
    {
        return DemandeConge::query()
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->whereDate('date_debut', '<=', today())
            ->whereDate('date_fin', '>=', today())
            ->with(['agent:id,nom,prenom,matricule', 'agent.affectationActuelle.direction:id,libelle', 'typeConge:id,libelle,decompte_jours_ouvres'])
            ->orderBy('date_fin')
            ->get()
            ->each(fn (DemandeConge $d) => $d->setAttribute('date_reprise', $this->conges->dateReprise($d)));
    }

    /** Demandes validées par le N+1, en attente de la validation RH (les plus anciennes d'abord). */
    private function congesAValider(): Collection
    {
        return DemandeConge::query()
            ->where('statut', StatutDemandeConge::VALIDEE_N1->value)
            ->with(['agent:id,nom,prenom,matricule', 'typeConge:id,libelle'])
            ->orderBy('manager_valide_le')
            ->orderBy('created_at')
            ->limit(8)
            ->get();
    }

    /**
     * Jours de congé validés (lundi → samedi) tombant dans la période, toutes personnes confondues.
     */
    public function joursCongeSurPeriode(Carbon $debut, Carbon $fin): int
    {
        return (int) DemandeConge::query()
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->whereDate('date_debut', '<=', $fin)
            ->whereDate('date_fin', '>=', $debut)
            ->get(['date_debut', 'date_fin'])
            ->sum(fn (DemandeConge $d) => $this->joursOuvrables(
                $d->date_debut->max($debut->copy()->startOfDay()),
                $d->date_fin->min($fin->copy()->startOfDay())
            ));
    }

    /**
     * Part des jours ouvrables des 30 derniers jours passés en congé validé.
     */
    private function tauxAbsence30Jours(int $effectif): array
    {
        $debut = today()->subDays(29);
        $fin   = today();

        $jours          = $this->joursCongeSurPeriode($debut, $fin);
        $joursOuvrables = $this->joursOuvrables($debut, $fin) * max(1, $effectif);

        return [
            'jours' => $jours,
            'taux'  => round($jours / max(1, $joursOuvrables) * 100, 1),
        ];
    }

    /** Demandes de congé créées par mois, par issue (12 derniers mois, du plus ancien au plus récent). */
    private function demandesParMois(int $nbMois): array
    {
        $debut = now()->startOfMonth()->subMonths($nbMois - 1);

        $demandes = DemandeConge::where('created_at', '>=', $debut)->get(['created_at', 'statut']);

        $mois = collect(CarbonPeriod::create($debut, '1 month', now()->startOfMonth()))
            ->mapWithKeys(fn (Carbon $m) => [$m->format('Y-m') => $m->locale('fr')->translatedFormat('M y')]);

        $series = ['validees' => [], 'en_cours' => [], 'refusees' => []];

        foreach ($mois->keys() as $cle) {
            $duMois = $demandes->filter(fn ($d) => $d->created_at->format('Y-m') === $cle);

            $series['validees'][] = $duMois->filter(fn ($d) => $d->statut === StatutDemandeConge::VALIDEE_RH)->count();
            $series['en_cours'][] = $duMois->filter(fn ($d) => in_array($d->statut, [StatutDemandeConge::EN_ATTENTE_N1, StatutDemandeConge::VALIDEE_N1], true))->count();
            $series['refusees'][] = $duMois->filter(fn ($d) => in_array($d->statut, [StatutDemandeConge::REJETEE_N1, StatutDemandeConge::REJETEE_RH, StatutDemandeConge::ANNULEE], true))->count();
        }

        return ['libelles' => $mois->values()->all()] + $series;
    }

    /** Jours de congé validés par type depuis le 1er janvier. */
    private function joursParTypeAnnee(): array
    {
        return DemandeConge::query()
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->whereYear('date_debut', now()->year)
            ->with('typeConge:id,libelle')
            ->get(['type_conge_id', 'nb_jours'])
            ->groupBy(fn ($d) => $d->typeConge?->libelle ?? 'Autre')
            ->map(fn ($items) => round((float) $items->sum('nb_jours'), 1))
            ->sortDesc()
            ->all();
    }

    // ------------------------------------------------------------------
    //  Demandes RH, contrats, masse salariale
    // ------------------------------------------------------------------

    private function demandesRhEnCours(): array
    {
        $enCours = DemandeRh::query()
            ->whereIn('statut', [
                StatutDemandeRh::Soumise->value,
                StatutDemandeRh::ATraiter->value,
                StatutDemandeRh::EnCours->value,
                StatutDemandeRh::InfosDemandees->value,
            ])
            ->with('typeDemande')
            ->get();

        return [
            'total'      => $enCours->count(),
            'nouvelles'  => $enCours->filter(fn ($d) => in_array($d->statut, [StatutDemandeRh::Soumise, StatutDemandeRh::ATraiter], true))->count(),
            'en_retard'  => $enCours->filter(fn ($d) => $d->estEnRetard())->count(),
        ];
    }

    /** Demandes RH en cours, par type de demande. */
    private function demandesRhParType(): array
    {
        return DemandeRh::query()
            ->whereIn('statut', [
                StatutDemandeRh::Soumise->value,
                StatutDemandeRh::ATraiter->value,
                StatutDemandeRh::EnCours->value,
                StatutDemandeRh::InfosDemandees->value,
            ])
            ->with('typeDemande:id,libelle')
            ->get()
            ->groupBy(fn ($d) => $d->typeDemande?->libelle ?? 'Autre')
            ->map->count()
            ->sortDesc()
            ->all();
    }

    private function contratsArrivantAEcheance(int $jours): Collection
    {
        return Contrat::query()
            ->where('statut', 'actif')
            ->whereNotNull('date_fin')
            ->whereDate('date_fin', '>=', today())
            ->whereDate('date_fin', '<=', today()->addDays($jours))
            ->whereHas('agent', fn (Builder $q) => $q->where(fn ($s) => $s->whereNull('statut')->orWhereNotIn('statut', self::STATUTS_SORTIE)))
            ->with('agent:id,nom,prenom,matricule')
            ->orderBy('date_fin')
            ->get();
    }

    /** Somme des salaires de base des contrats actifs (null si non renseignée). */
    private function masseSalariale(): ?float
    {
        $total = (float) Contrat::where('statut', 'actif')->sum('salaire_base');

        return $total > 0 ? $total : null;
    }

    // ------------------------------------------------------------------

    /** Jours du lundi au samedi entre deux dates incluses. */
    private function joursOuvrables(Carbon $debut, Carbon $fin): int
    {
        if ($fin->lt($debut)) {
            return 0;
        }

        $jours = 0;
        foreach (CarbonPeriod::create($debut->copy()->startOfDay(), $fin->copy()->startOfDay()) as $jour) {
            if (! $jour->isSunday()) {
                $jours++;
            }
        }

        return $jours;
    }
}
