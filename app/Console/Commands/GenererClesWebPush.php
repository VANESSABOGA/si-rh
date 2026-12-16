<?php

namespace App\Console\Commands;

use App\Services\WebPush\WebPushService;
use Illuminate\Console\Command;

/**
 * Génère les clés VAPID des notifications push et les écrit dans le .env.
 *
 *   php artisan sirh:webpush-cles           → crée les clés si elles n'existent pas
 *   php artisan sirh:webpush-cles --force   → les remplace (les abonnements existants
 *                                             devront être réactivés par les utilisateurs)
 */
class GenererClesWebPush extends Command
{
    protected $signature = 'sirh:webpush-cles {--force : Remplacer les clés existantes} {--afficher : Afficher les clés sans modifier le .env}';

    protected $description = 'Génère les clés VAPID des notifications push et les enregistre dans le .env';

    public function handle(): int
    {
        $cles = WebPushService::genererClesVapid();

        $lignes = [
            'VAPID_PUBLIC_KEY'  => $cles['public'],
            'VAPID_PRIVATE_KEY' => $cles['private'],
        ];

        if ($this->option('afficher')) {
            foreach ($lignes as $cle => $valeur) {
                $this->line("{$cle}={$valeur}");
            }

            return self::SUCCESS;
        }

        $fichier = $this->laravel->environmentFilePath();
        if (! is_file($fichier)) {
            $this->error("Fichier .env introuvable ({$fichier}). Utilisez --afficher et copiez les lignes.");

            return self::FAILURE;
        }

        $env = file_get_contents($fichier);

        if (preg_match('/^VAPID_PRIVATE_KEY=.+$/m', $env) && ! $this->option('force')) {
            $this->info('Les clés VAPID existent déjà dans le .env (utilisez --force pour les remplacer).');

            return self::SUCCESS;
        }

        foreach ($lignes as $cle => $valeur) {
            $env = preg_match("/^{$cle}=.*$/m", $env)
                ? preg_replace("/^{$cle}=.*$/m", "{$cle}={$valeur}", $env)
                : rtrim($env) . PHP_EOL . "{$cle}={$valeur}" . PHP_EOL;
        }

        file_put_contents($fichier, $env);

        $this->info('Clés VAPID enregistrées dans le .env.');
        $this->line('Pensez à lancer : php artisan config:clear');

        return self::SUCCESS;
    }
}
