<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatutDemandeConge;
use App\Http\Controllers\Controller;
use App\Models\DemandeConge;
use App\Models\Direction;
use App\Models\TypeConge;
use App\Services\DemandeCongePdfService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Calendrier des congés (RH / admin) : qui est absent aujourd'hui, départs et
 * retours à venir, et vue calendrier des congés validés (et, en option, en cours de validation).
 */
class CongeCalendrierController extends Controller
{
    /** Couleurs bien distinctes, attribuées aux types de congé dans l'ordre de leur identifiant. */
    private const PALETTE = ['#2563eb', '#15803d', '#c2410c', '#7c3aed', '#be123c', '#0e7490', '#a16207', '#db2777', '#475569'];

    /** @var array<int,int>|null position de chaque type de congé */
    private ?array $rangTypes = null;

    private const STATUTS_EN_COURS = [
        StatutDemandeConge::EN_ATTENTE_N1,
        StatutDemandeConge::VALIDEE_N1,
    ];

    public function __construct(private DemandeCongePdfService $pdf)
    {
    }

    public function index(): View
    {
        $aujourdhui = today();

        $absents = $this->requete([StatutDemandeConge::VALIDEE_RH])
            ->whereDate('date_debut', '<=', $aujourdhui)
            ->whereDate('date_fin', '>=', $aujourdhui)
            ->orderBy('date_fin')
            ->get()
            ->each(fn (DemandeConge $d) => $d->setAttribute('date_reprise', $this->pdf->dateReprise($d)));

        $departs = $this->requete([StatutDemandeConge::VALIDEE_RH])
            ->whereDate('date_debut', '>', $aujourdhui)
            ->whereDate('date_debut', '<=', $aujourdhui->copy()->addDays(7))
            ->orderBy('date_debut')
            ->get();

        $enValidationAujourdhui = DemandeConge::query()
            ->whereIn('statut', $this->valeurs(self::STATUTS_EN_COURS))
            ->whereDate('date_debut', '<=', $aujourdhui)
            ->whereDate('date_fin', '>=', $aujourdhui)
            ->count();

        $kpis = [
            'absents'     => $absents->count(),
            'departs'     => $departs->count(),
            'retours'     => $absents->filter(fn ($d) => $d->date_reprise && $d->date_reprise->lte($aujourdhui->copy()->addDays(7)))->count(),
            'a_valider'   => DemandeConge::where('statut', StatutDemandeConge::VALIDEE_N1->value)->count(),
        ];

        $types = TypeConge::orderBy('libelle')->get(['id', 'code', 'libelle'])
            ->each(fn (TypeConge $t) => $t->setAttribute('couleur', $this->couleur($t->id)));

        return view('conges.admin.calendrier', [
            'absents'                => $absents,
            'departs'                => $departs,
            'enValidationAujourdhui' => $enValidationAujourdhui,
            'kpis'                   => $kpis,
            'types'                  => $types,
            'directions'             => Direction::orderBy('libelle')->get(['id', 'libelle']),
        ]);
    }

    /**
     * Évènements FullCalendar (paramètres start / end envoyés par le calendrier).
     */
    public function evenements(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'start'         => ['required', 'date'],
            'end'           => ['required', 'date'],
            'direction_id'  => ['nullable', 'integer'],
            'type_conge_id' => ['nullable', 'integer'],
            'en_cours'      => ['nullable', 'boolean'],
        ]);

        $statuts = [StatutDemandeConge::VALIDEE_RH];
        if ($request->boolean('en_cours')) {
            $statuts = array_merge($statuts, self::STATUTS_EN_COURS);
        }

        $debut = Carbon::parse($donnees['start'])->startOfDay();
        $fin   = Carbon::parse($donnees['end'])->startOfDay();

        $demandes = $this->requete($statuts)
            ->whereDate('date_debut', '<', $fin)
            ->whereDate('date_fin', '>=', $debut)
            ->when($donnees['direction_id'] ?? null, fn (Builder $q, $id) => $q->whereHas(
                'agent.affectationActuelle',
                fn (Builder $a) => $a->where('direction_id', $id)
            ))
            ->when($donnees['type_conge_id'] ?? null, fn (Builder $q, $id) => $q->where('type_conge_id', $id))
            ->orderBy('date_debut')
            ->limit(1000)
            ->get();

        return response()->json($demandes->map(fn (DemandeConge $d) => $this->evenement($d))->values());
    }

    // ------------------------------------------------------------------

    private function requete(array $statuts): Builder
    {
        return DemandeConge::query()
            ->whereIn('statut', $this->valeurs($statuts))
            ->with([
                'agent:id,nom,prenom,matricule,photo',
                'agent.affectationActuelle.direction:id,libelle',
                'agent.affectationActuelle.poste:id,libelle',
                'typeConge:id,code,libelle,decompte_jours_ouvres',
            ]);
    }

    private function evenement(DemandeConge $d): array
    {
        $valide  = $d->statut === StatutDemandeConge::VALIDEE_RH;
        $couleur = $this->couleur($d->type_conge_id);
        $agent   = $d->agent;

        return [
            'id'              => $d->id,
            'title'           => $agent ? mb_strtoupper($agent->nom) . ' ' . $agent->prenom : 'Agent #' . $d->agent_id,
            'start'           => $d->date_debut->toDateString(),
            // FullCalendar : date de fin exclusive
            'end'             => $d->date_fin->copy()->addDay()->toDateString(),
            'allDay'          => true,
            'url'             => route('admin.conges.show', $d->id),
            'backgroundColor' => $valide ? $couleur : '#ffffff',
            'borderColor'     => $couleur,
            'textColor'       => $valide ? '#ffffff' : $couleur,
            'classNames'      => $valide ? ['conge-valide'] : ['conge-en-cours'],
            'extendedProps'   => [
                'matricule' => $agent?->matricule,
                'type'      => $d->typeConge?->libelle,
                'statut'    => $d->statut->label(),
                'valide'    => $valide,
                'du'        => $d->date_debut->format('d/m/Y'),
                'au'        => $d->date_fin->format('d/m/Y'),
                'jours'     => (float) $d->nb_jours,
                'direction' => $agent?->affectationActuelle?->direction?->libelle,
                'poste'     => $agent?->affectationActuelle?->poste?->libelle,
                'reprise'   => $this->pdf->dateReprise($d)?->format('d/m/Y'),
            ],
        ];
    }

    private function couleur(?int $typeId): string
    {
        $this->rangTypes ??= TypeConge::orderBy('id')->pluck('id')->flip()->all();

        return self::PALETTE[($this->rangTypes[(int) $typeId] ?? count(self::PALETTE) - 1) % count(self::PALETTE)];
    }

    /** @param StatutDemandeConge[] $statuts */
    private function valeurs(array $statuts): array
    {
        return array_map(fn (StatutDemandeConge $s) => $s->value, $statuts);
    }
}
