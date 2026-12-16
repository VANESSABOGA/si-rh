<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('conges:reporter-soldes')->yearlyOn(1, 1, '00:05');

        // Objectifs & évaluation : ouverture de l'autoévaluation à la date prévue par la campagne.
        $schedule->command('evaluations:ouvrir-evaluation')->dailyAt('06:10')->withoutOverlapping();

        // Traitement de la file d'attente des emails (QUEUE_CONNECTION=database)
        // sur un hébergement sans superviseur : nécessite le cron "schedule:run".
        if (config('queue.default') === 'database') {
            $schedule->command('queue:work --stop-when-empty --tries=3 --max-time=55')
                ->everyMinute()
                ->withoutOverlapping();
        }

        // Purge des notifications applicatives lues depuis plus de 6 mois.
        $schedule->call(function () {
            \Illuminate\Notifications\DatabaseNotification::query()
                ->whereNotNull('read_at')
                ->where('read_at', '<', now()->subMonths(6))
                ->delete();
        })->weekly()->name('purge-notifications')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
