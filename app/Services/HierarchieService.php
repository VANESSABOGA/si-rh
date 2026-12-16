<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\AgentAffectation;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\RangHierarchique;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Règles de rattachement hiérarchique d'un agent.
 *
 * Supérieur proposé :
 *   - collaborateur      → chef du département, sinon directeur de la direction, sinon DG ;
 *   - chef de département → directeur de la direction, sinon DG ;
 *   - directeur adjoint   → directeur de la direction, sinon DG ;
 *   - directeur           → DG ;
 *   - DGA                 → DG ;
 *   - DG                  → PDG s'il existe, sinon personne (sommet).
 *
 * Les responsables sont reconnus par la catégorie hiérarchique de leur
 * affectation active (CHEF_DEPARTEMENT, DIRECTEUR, DG, PDG), à défaut par
 * le libellé de leur poste (« Chef de département… », « Directeur… »).
 */
class HierarchieService
{
    public const TYPE_DIRECTION_GENERALE = 'direction_generale';
    public const TYPE_DIRECTEUR = 'directeur';
    public const TYPE_CHEF_DEPARTEMENT = 'chef_departement';
    public const TYPE_COLLABORATEUR = 'collaborateur';

    /** Codes de catégorie de la direction générale. */
    private const CODES_DIRECTION_GENERALE = ['PDG', 'DG', 'DGA'];

    /** Codes de direction reconnus comme « Direction générale ». */
    private const CODES_DIRECTION_GENERALE_ORG = ['DGEN', 'DG'];

    /**
     * Type de fonction d'après la catégorie hiérarchique.
     */
    public function type(?RangHierarchique $rang): string
    {
        return match (true) {
            $rang === null => self::TYPE_COLLABORATEUR,
            in_array($rang->code, self::CODES_DIRECTION_GENERALE, true) => self::TYPE_DIRECTION_GENERALE,
            in_array($rang->code, ['DIRECTEUR', 'DIRECTEUR_ADJOINT'], true) => self::TYPE_DIRECTEUR,
            $rang->code === 'CHEF_DEPARTEMENT' => self::TYPE_CHEF_DEPARTEMENT,
            default => self::TYPE_COLLABORATEUR,
        };
    }

    /**
     * Direction « Direction générale » (code DGEN), si elle existe.
     */
    public function directionGenerale(): ?Direction
    {
        return Direction::whereIn('code', self::CODES_DIRECTION_GENERALE_ORG)->first()
            ?? Direction::where('libelle', 'like', '%GÉNÉRALE%')->orWhere('libelle', 'like', '%GENERALE%')->first();
    }

    /**
     * Propose le supérieur hiérarchique d'un nouvel agent.
     *
     * @return array{agent: ?Agent, niveau: ?string, raison: string}
     */
    public function proposerSuperieur(?int $directionId, ?int $departementId, ?RangHierarchique $rang, ?int $exclureAgentId = null): array
    {
        $type = $this->type($rang);

        // Direction générale
        if ($type === self::TYPE_DIRECTION_GENERALE) {
            if ($rang->code === 'PDG') {
                return $this->resultat(null, null, 'Le PDG est au sommet de l\'organigramme : pas de supérieur.');
            }

            if ($rang->code === 'DG') {
                $pdg = $this->agentAyantRang(['PDG'], exclure: $exclureAgentId);

                return $pdg
                    ? $this->resultat($pdg, 'pdg', 'Président Directeur Général')
                    : $this->resultat(null, null, 'Le Directeur Général est au sommet de l\'organigramme : pas de supérieur.');
            }

            return $this->versDg('Directeur Général', $exclureAgentId);
        }

        // Directeur (titulaire) : rattaché au DG
        if ($type === self::TYPE_DIRECTEUR && $rang->code === 'DIRECTEUR') {
            return $this->versDg('Directeur Général', $exclureAgentId);
        }

        // Collaborateur : d'abord le chef de son département
        if ($type === self::TYPE_COLLABORATEUR && $departementId) {
            $chef = $this->chefDepartement($departementId, $exclureAgentId);
            if ($chef) {
                $departement = Departement::find($departementId);

                return $this->resultat($chef, 'departement', 'Chef du département ' . ($departement?->libelle ?? ''));
            }
        }

        // Chef de département, directeur adjoint, ou collaborateur sans chef : le directeur
        if ($directionId) {
            $directeur = $this->directeurDirection($directionId, $exclureAgentId);
            if ($directeur) {
                $direction = Direction::find($directionId);

                $raison = ($type === self::TYPE_COLLABORATEUR && $departementId)
                    ? 'Aucun chef dans ce département : directeur de la ' . ($direction?->libelle ?? 'direction')
                    : 'Directeur de la ' . ($direction?->libelle ?? 'direction');

                return $this->resultat($directeur, 'direction', $raison);
            }
        }

        // Par défaut : le DG
        $raison = $directionId
            ? 'Aucun responsable dans cette direction : Directeur Général par défaut'
            : 'Directeur Général par défaut';

        return $this->versDg($raison, $exclureAgentId);
    }

    /**
     * Responsable actuel du poste que va occuper le nouvel agent
     * (pour prévenir d'un remplacement ou d'un doublon).
     */
    public function responsableActuel(?int $directionId, ?int $departementId, ?RangHierarchique $rang): ?Agent
    {
        return match (true) {
            $rang === null => null,
            $rang->code === 'CHEF_DEPARTEMENT' && $departementId => $this->chefDepartement($departementId),
            $rang->code === 'DIRECTEUR' && $directionId => $this->directeurDirection($directionId),
            in_array($rang->code, ['DG', 'PDG'], true) => $this->agentAyantRang([$rang->code]),
            default => null,
        };
    }

    /**
     * Affectations qui passeront sous le nouvel agent s'il prend la tête
     * du département (chef) ou de la direction (directeur).
     *
     * Sont concernés les agents du périmètre, de catégorie inférieure, dont le
     * supérieur actuel est absent, extérieur au périmètre (directeur, DG pris
     * par défaut) ou le responsable qu'il remplace. Un agent déjà encadré par
     * un chef de son périmètre n'est pas déplacé.
     */
    public function equipeARattacher(?int $directionId, ?int $departementId, ?RangHierarchique $rang, ?int $exclureAgentId = null): Builder
    {
        $query = AgentAffectation::query()
            ->where('statut', 'actif')
            ->whereNull('date_fin')
            ->when($exclureAgentId, fn ($q) => $q->where('agent_id', '!=', $exclureAgentId));

        if ($rang?->code === 'CHEF_DEPARTEMENT' && $departementId) {
            $colonne = 'departement_id';
            $valeur = $departementId;
            $ancien = $this->chefDepartement($departementId, $exclureAgentId);
        } elseif ($rang?->code === 'DIRECTEUR' && $directionId) {
            $colonne = 'direction_id';
            $valeur = $directionId;
            $ancien = $this->directeurDirection($directionId, $exclureAgentId);
        } else {
            return $query->whereRaw('1 = 0');
        }

        // Agents du même périmètre et de catégorie inférieure : leurs subordonnés
        // sont déjà encadrés sur place (un directeur rattaché au département ne compte pas)
        $encadrantsDuPerimetre = AgentAffectation::query()
            ->where('statut', 'actif')
            ->whereNull('date_fin')
            ->where($colonne, $valeur)
            ->when($ancien, fn ($q) => $q->where('agent_id', '!=', $ancien->id))
            ->where(fn ($q) => $q->whereNull('rang_hierarchique_id')
                ->orWhereHas('rangHierarchique', fn ($r) => $r->where('niveau', '>', $rang->niveau)))
            ->pluck('agent_id')
            ->map(fn ($id) => (string) $id)
            ->all();

        return $query->where($colonne, $valeur)
            ->when($ancien, fn ($q) => $q->where('agent_id', '!=', $ancien->id))
            ->where(fn ($q) => $q->whereNull('rang_hierarchique_id')
                ->orWhereHas('rangHierarchique', fn ($r) => $r->where('niveau', '>', $rang->niveau)))
            ->where(fn ($q) => $q->whereNull('superieur_id')
                ->orWhere('superieur_id', '')
                ->orWhereNotIn('superieur_id', $encadrantsDuPerimetre ?: ['-1']));
    }

    /**
     * Rattache l'équipe du département / de la direction au nouvel agent.
     */
    public function rattacherEquipe(Agent $nouveau, ?int $directionId, ?int $departementId, ?RangHierarchique $rang): int
    {
        return DB::transaction(fn () => $this->equipeARattacher($directionId, $departementId, $rang, $nouveau->id)
            ->update(['superieur_id' => $nouveau->id, 'updated_at' => now()]));
    }

    // ------------------------------------------------------------------
    //  Recherche des responsables
    // ------------------------------------------------------------------

    public function chefDepartement(int $departementId, ?int $exclure = null): ?Agent
    {
        return $this->agentAyantRang(['CHEF_DEPARTEMENT'], departementId: $departementId, exclure: $exclure)
            ?? $this->agentParPoste('Chef de d%', departementId: $departementId, exclure: $exclure);
    }

    public function directeurDirection(int $directionId, ?int $exclure = null): ?Agent
    {
        // La direction générale n'a pas de « directeur » : c'est le DG
        if (in_array(Direction::find($directionId)?->code, self::CODES_DIRECTION_GENERALE_ORG, true)) {
            return $this->directeurGeneral($exclure);
        }

        return $this->agentAyantRang(['DIRECTEUR'], directionId: $directionId, exclure: $exclure)
            ?? $this->agentParPoste('Directeur%', directionId: $directionId, exclure: $exclure, sauf: ['Directeur Général%', 'Directeur Adjoint%']);
    }

    public function directeurGeneral(?int $exclure = null): ?Agent
    {
        return $this->agentAyantRang(['DG'], exclure: $exclure)
            ?? $this->agentAyantRang(['PDG'], exclure: $exclure)
            ?? $this->agentParPoste('Directeur Général', exclure: $exclure);
    }

    private function versDg(string $raison, ?int $exclure): array
    {
        $dg = $this->directeurGeneral($exclure);

        return $dg
            ? $this->resultat($dg, 'dg', $raison)
            : $this->resultat(null, null, 'Aucun Directeur Général enregistré : choisissez le supérieur manuellement.');
    }

    private function agentAyantRang(array $codes, ?int $directionId = null, ?int $departementId = null, ?int $exclure = null): ?Agent
    {
        $affectation = $this->affectationsActives($exclure)
            ->whereHas('rangHierarchique', fn ($q) => $q->whereIn('code', $codes))
            ->when($directionId, fn ($q) => $q->where('direction_id', $directionId))
            ->when($departementId, fn ($q) => $q->where('departement_id', $departementId))
            ->latest('date_debut')
            ->first();

        return $affectation?->agent;
    }

    private function agentParPoste(string $motif, ?int $directionId = null, ?int $departementId = null, ?int $exclure = null, array $sauf = []): ?Agent
    {
        $affectation = $this->affectationsActives($exclure)
            ->whereHas('poste', function ($q) use ($motif, $sauf) {
                $q->where('libelle', 'like', $motif);
                foreach ($sauf as $exclu) {
                    $q->where('libelle', 'not like', $exclu);
                }
            })
            ->when($directionId, fn ($q) => $q->where('direction_id', $directionId))
            ->when($departementId, fn ($q) => $q->where('departement_id', $departementId))
            ->latest('date_debut')
            ->first();

        return $affectation?->agent;
    }

    private function affectationsActives(?int $exclure): Builder
    {
        return AgentAffectation::query()
            ->with('agent')
            ->where('statut', 'actif')
            ->whereNull('date_fin')
            ->whereHas('agent', fn ($q) => $q->whereNotIn('statut', ['inactif', 'sorti']))
            ->when($exclure, fn ($q) => $q->where('agent_id', '!=', $exclure));
    }

    private function resultat(?Agent $agent, ?string $niveau, string $raison): array
    {
        return ['agent' => $agent, 'niveau' => $niveau, 'raison' => $raison];
    }
}
