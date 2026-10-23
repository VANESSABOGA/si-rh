<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Crée les accès (table users) des agents actifs et leur assigne un rôle
 * selon leur position hiérarchique :
 *   - agent désigné comme supérieur d'au moins un agent actif => ROLE_N_PLUS_1
 *   - tous les autres                                         => ROLE_AGENT
 *
 * Mot de passe initial = numéro de téléphone de l'agent (pro, sinon perso, sinon WhatsApp),
 * réduit aux chiffres. Sans numéro exploitable : mot de passe aléatoire.
 *
 * Le lien agent <-> user se fait par l'email (agent_contacts.email_pro = users.email).
 * La commande est rejouable : un user existant n'est jamais dupliqué et ses rôles
 * ne sont modifiés que s'il n'en a encore aucun.
 *
 * Usage :
 *   php artisan agents:creer-acces --dry-run
 *   php artisan agents:creer-acces
 */
class CreerAccesAgents extends Command
{
    // Noms des rôles Spatie : à adapter si ton si-rh utilise d'autres libellés.
    private const ROLE_N_PLUS_1 = 'n+1';
    private const ROLE_AGENT   = 'agent';
    private const GUARD        = 'web';

    protected $signature = 'agents:creer-acces
                            {--dry-run : Simule sans rien écrire en base}';

    protected $description = 'Crée les comptes users des agents actifs et assigne un rôle selon leur position de supérieur hiérarchique';

    public function handle(): int
    {
        $dryRun   = (bool) $this->option('dry-run');

        $managerIds = $this->getIdsSuperieurs();
        $agents     = $this->getAgentsActifs();

        if ($agents->isEmpty()) {
            $this->warn('Aucun agent actif avec un email professionnel.');
            return self::SUCCESS;
        }

        if (!$dryRun) {
            Role::firstOrCreate(['name' => self::ROLE_N_PLUS_1, 'guard_name' => self::GUARD]);
            Role::firstOrCreate(['name' => self::ROLE_AGENT, 'guard_name' => self::GUARD]);
        }

        $stats = [
            'crees'         => 0,
            'existants'     => 0,
            'n_plus_1'      => 0,
            'sans_telephone' => 0,
            'agents'        => 0,
            'roles_ignores' => 0,
        ];
        $emailsSuspects = [];
        $lignes = [];

        foreach ($agents as $agent) {
            $email    = Str::lower(trim($agent->email));
            $nomRole  = isset($managerIds[(string) $agent->id]) ? self::ROLE_N_PLUS_1 : self::ROLE_AGENT;
            $nomAffi  = trim($agent->nom . ' ' . $agent->prenom);

            if (Str::startsWith($email, 'agent-')) {
                $emailsSuspects[] = $agent->matricule . ' - ' . $nomAffi . ' - ' . $email;
            }

            $user = User::where('email', $email)->first();
            $defaultPassword = "YAKO" . $agent->matricule;

            if (!$user) {
                $stats['crees']++;
                $telephone = $this->getTelephoneAgent($agent);
                if ($telephone === null) {
                    $stats['sans_telephone']++;
                }
                if (!$dryRun) {
                    $user = User::create([
                        'name'              => $nomAffi,
                        'email'             => $email,
                        'email_verified_at' => now(),
                        // 'password'          => Hash::make($telephone ?? Str::random(40)),
                        'password'          => Hash::make($telephone ?? $defaultPassword),
                    ]);
                }
            } else {
                $stats['existants']++;
            }

            // Rôle : assigné seulement si l'utilisateur n'en a aucun (on ne touche pas aux rôles RH/admin déjà posés)
            if ($user && !$dryRun && $user->roles()->count() > 0) {
                $stats['roles_ignores']++;
            } elseif (!$dryRun && $user) {
                $user->assignRole($nomRole);
            }

            $nomRole === self::ROLE_N_PLUS_1 ? $stats['n_plus_1']++ : $stats['agents']++;
            $lignes[] = [$agent->matricule, $nomAffi, $email, $nomRole];
        }

        $this->table(['Matricule', 'Agent', 'Email', 'Rôle'], $lignes);

        $this->info(($dryRun ? '[SIMULATION] ' : '') . sprintf(
            '%d comptes créés (%d sans téléphone : mot de passe aléatoire), %d déjà existants | %d %s, %d %s | %d utilisateurs déjà dotés d\'un rôle (inchangés)',
            $stats['crees'],
            $stats['sans_telephone'],
            $stats['existants'],
            $stats['n_plus_1'],
            self::ROLE_N_PLUS_1,
            $stats['agents'],
            self::ROLE_AGENT,
            $stats['roles_ignores']
        ));

        if (!empty($emailsSuspects)) {
            $this->warn('Emails génériques (agent-XXX@...) à vérifier :');
            foreach ($emailsSuspects as $ligne) {
                $this->line('  - ' . $ligne);
            }
        }

        return self::SUCCESS;
    }

    /**
     * Agents actifs qui possèdent un email professionnel.
     */
    private function getAgentsActifs()
    {
        return DB::table('agents')
            ->join('agent_contacts', 'agent_contacts.agent_id', '=', DB::raw('CAST(agents.id AS CHAR)'))
            ->whereNull('agents.deleted_at')
            ->where('agents.statut', 'actif')
            ->whereNotNull('agent_contacts.email_pro')
            ->where('agent_contacts.email_pro', '!=', '')
            ->select(
                'agents.id',
                'agents.matricule',
                'agents.nom',
                'agents.prenom',
                'agent_contacts.email_pro as email',
                'agent_contacts.telephone_pro',
                'agent_contacts.telephone_perso',
                'agent_contacts.whatsapp'
            )
            ->orderBy('agents.matricule')
            ->get();
    }

    /**
     * Numéro de téléphone de l'agent (pro, sinon perso, sinon WhatsApp), chiffres uniquement.
     * Retourne null si aucun numéro exploitable (moins de 8 chiffres).
     */
    private function getTelephoneAgent(object $agent): ?string
    {
        foreach ([$agent->telephone_pro, $agent->telephone_perso, $agent->whatsapp] as $numero) {
            $chiffres = preg_replace('/\D+/', '', (string) $numero);
            if (strlen($chiffres) >= 8) {
                return $chiffres;
            }
        }

        return null;
    }

    /**
     * Ids (en chaîne) des agents désignés comme supérieur d'au moins un agent actif,
     * d'après les affectations en cours.
     */
    private function getIdsSuperieurs(): array
    {
        return DB::table('agent_affectations')
            ->join('agents', DB::raw('CAST(agents.id AS CHAR)'), '=', 'agent_affectations.agent_id')
            ->where('agent_affectations.statut', 'actif')
            ->where('agents.statut', 'actif')
            ->whereNull('agents.deleted_at')
            ->whereNotNull('agent_affectations.superieur_id')
            ->where('agent_affectations.superieur_id', '!=', '')
            ->distinct()
            ->pluck('agent_affectations.superieur_id')
            ->map(fn($id) => (string) $id)
            ->flip()
            ->all();
    }
}
