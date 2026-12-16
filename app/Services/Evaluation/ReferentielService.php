<?php

namespace App\Services\Evaluation;

use App\Models\Evaluation\AxeStrategique;
use App\Models\Evaluation\Bareme;
use App\Models\Evaluation\Dimension;
use App\Models\Evaluation\ObjectifImpose;
use App\Models\Evaluation\Parametre;
use App\Models\Evaluation\Tranche;

/**
 * Contrôles de cohérence des référentiels et copie figée pour une campagne.
 * Règles : RG-01 (pondérations = 100 %), RG-02 (poids des sous-dimensions = 100 % par dimension),
 * RG-03 (copie figée à l'ouverture), RG-13 (bornes des tranches croissantes), RG-19 (points).
 */
class ReferentielService
{
    /** Tolérance des sommes : les poids de 1/3 sont stockés arrondis (0,333333 × 3). */
    public const TOLERANCE = 0.0005;

    /** RG-19 : points sur 100 d'une note du barème. */
    public static function points(int|float $note, int|float $noteMax): float
    {
        return $noteMax > 0 ? $note * 100 / $noteMax : 0.0;
    }

    /**
     * Contrôles affichés dans l'écran des paramètres et exigés avant l'ouverture d'une campagne.
     *
     * @return array<int, array{code:string, libelle:string, ok:bool, detail:string}>
     */
    public function controles(?int $exercice = null): array
    {
        $dimensions = Dimension::where('actif', true)->with(['sousDimensions' => fn ($q) => $q->where('actif', true)])->orderBy('ordre')->get();
        $noteMin = (int) Parametre::valeur(Parametre::NOTE_MIN, 1);
        $noteMax = (int) Parametre::valeur(Parametre::NOTE_MAX, 4);
        $nbMin   = (int) Parametre::valeur(Parametre::NB_OBJ_MIN, 1);
        $nbMax   = (int) Parametre::valeur(Parametre::NB_OBJ_MAX, 3);

        $controles = [];

        // RG-01
        $total = $dimensions->sum('ponderation');
        $controles[] = [
            'code'    => 'RG-01',
            'libelle' => 'Total des pondérations des dimensions = 100 %',
            'ok'      => $dimensions->isNotEmpty() && abs($total - 1) <= self::TOLERANCE,
            'detail'  => 'Total actuel : ' . self::pourcent($total),
        ];

        // RG-02
        $ecarts = $dimensions
            ->filter(fn ($d) => $d->sousDimensions->isEmpty() || abs($d->sousDimensions->sum('poids') - 1) > self::TOLERANCE)
            ->map(fn ($d) => "{$d->code} : " . self::pourcent($d->sousDimensions->sum('poids')));
        $controles[] = [
            'code'    => 'RG-02',
            'libelle' => 'Chaque dimension totalise 100 % avec ses sous-dimensions',
            'ok'      => $dimensions->isNotEmpty() && $ecarts->isEmpty(),
            'detail'  => $ecarts->isEmpty() ? 'Toutes les dimensions sont à 100 %' : 'À corriger — ' . $ecarts->implode(', '),
        ];

        // Barème complet de P_NOTE_MIN à P_NOTE_MAX (RG-19)
        $notes    = Bareme::orderBy('note')->pluck('note')->all();
        $attendus = $noteMin <= $noteMax ? range($noteMin, $noteMax) : [];
        $controles[] = [
            'code'    => 'RG-19',
            'libelle' => "Barème complet de {$noteMin} à {$noteMax}",
            'ok'      => $notes === $attendus && $noteMin >= 1,
            'detail'  => 'Notes présentes : ' . (implode(', ', $notes) ?: 'aucune'),
        ];

        // RG-13 : bornes strictement croissantes dans l'ordre d'affichage
        $tranches = Tranche::orderBy('ordre')->get();
        $croissantes = $tranches->isNotEmpty() && $tranches->sliding(2)->every(fn ($p) => $p->last()->borne_min > $p->first()->borne_min);
        $controles[] = [
            'code'    => 'RG-13',
            'libelle' => 'Tranches de performance aux bornes croissantes',
            'ok'      => $croissantes && $tranches->first()?->borne_min <= self::points($noteMin, $noteMax) + self::TOLERANCE,
            'detail'  => $tranches->isEmpty()
                ? 'Aucune tranche'
                : 'La première tranche doit commencer au score minimum possible (' . self::nombre(self::points($noteMin, $noteMax)) . ')',
        ];

        // RG-05 : bornes du nombre d'objectifs
        $controles[] = [
            'code'    => 'RG-05',
            'libelle' => "Nombre d'objectifs par sous-dimension cohérent",
            'ok'      => $nbMin >= 1 && $nbMax >= $nbMin,
            'detail'  => "Entre {$nbMin} et {$nbMax} objectif(s)",
        ];

        if ($exercice) {
            $axes = AxeStrategique::where('exercice', $exercice)->where('actif', true)->count();
            $controles[] = [
                'code'    => 'Axes',
                'libelle' => "Au moins un objectif stratégique actif pour {$exercice}",
                'ok'      => $axes > 0,
                'detail'  => $axes . ' objectif(s) stratégique(s) actif(s)',
            ];
        }

        return $controles;
    }

    public function estValide(?int $exercice = null): bool
    {
        return collect($this->controles($exercice))->every(fn ($c) => $c['ok']);
    }

    /**
     * Copie figée des paramètres pour une campagne (RG-03). Les lots suivants
     * (fiches, calculs) lisent exclusivement cette copie.
     */
    public function copieFigee(int $exercice): array
    {
        $noteMax = (int) Parametre::valeur(Parametre::NOTE_MAX, 4);

        return [
            'version'    => 1,
            'genere_le'  => now()->toIso8601String(),
            'parametres' => Parametre::orderBy('id')->get()->mapWithKeys(fn ($p) => [$p->code => $p->valeur])->all(),
            'dimensions' => Dimension::where('actif', true)->orderBy('ordre')
                ->with(['sousDimensions' => fn ($q) => $q->where('actif', true)])
                ->get()
                ->map(fn ($d) => [
                    'code'            => $d->code,
                    'libelle'         => $d->libelle,
                    'definition'      => $d->definition,
                    'description'     => $d->description,
                    'ponderation'     => $d->ponderation,
                    'ordre'           => $d->ordre,
                    'sous_dimensions' => $d->sousDimensions->map(fn ($s) => [
                        'code'        => $s->code,
                        'libelle'     => $s->libelle,
                        'description' => $s->description,
                        'poids'       => $s->poids,
                        'ordre'       => $s->ordre,
                    ])->values()->all(),
                ])->values()->all(),
            'bareme' => Bareme::orderBy('note')->get()->map(fn ($b) => [
                'note'    => $b->note,
                'libelle' => $b->libelle,
                'lecture' => $b->lecture,
                'points'  => self::points($b->note, $noteMax),
            ])->all(),
            'tranches' => Tranche::orderBy('ordre')->get()->map(fn ($t) => $t->only(['code', 'libelle', 'borne_min', 'equivalence', 'ordre']))->all(),
            'axes_strategiques' => AxeStrategique::where('exercice', $exercice)->where('actif', true)->orderBy('code')->get()
                ->map(fn ($a) => $a->only(['code', 'axe', 'chantier']))->all(),
            'objectifs_imposes' => ObjectifImpose::where('actif', true)->with(['sousDimension', 'axeStrategique'])->orderBy('code')->get()
                ->map(fn ($o) => [
                    'code'                 => $o->code,
                    'sous_dimension_code'  => $o->sousDimension?->code,
                    'axe_strategique_code' => $o->axeStrategique?->code,
                    'populations'          => $o->populations,
                    'libelle'              => $o->libelle,
                    'indicateur'           => $o->indicateur,
                    'cible'                => $o->cible,
                    'echeance'             => $o->echeance,
                ])->all(),
        ];
    }

    public static function pourcent(float $valeur): string
    {
        return self::nombre($valeur * 100) . ' %';
    }

    public static function nombre(float $valeur): string
    {
        return rtrim(rtrim(number_format($valeur, 2, ',', ' '), '0'), ',');
    }
}
