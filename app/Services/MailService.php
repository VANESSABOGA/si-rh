<?php

namespace App\Services;

use App\Mail\GenericMail;
use App\Models\Agent;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailService
{
    /**
     * Envoi immédiat (synchrone).
     */
    public function sendNow(
        string|array $to,
        string       $subject,
        string       $view,
        array        $data = [],
        array        $options = []
    ): bool {
        return $this->dispatch($to, $subject, $view, $data, $options, queue: false);
    }

    /**
     * Envoi asynchrone (via queue — recommandé pour plusieurs destinataires).
     */
    public function sendLater(
        string|array $to,
        string       $subject,
        string       $view,
        array        $data = [],
        array        $options = []
    ): bool {
        return $this->dispatch($to, $subject, $view, $data, $options, queue: true);
    }

    /**
     * Envoi en masse à plusieurs destinataires.
     */
    public function sendToMany(
        array  $recipients,   // [['email' => '...', 'data' => [...]], ...]
        string $subject,
        string $view,
        array  $options = []
    ): int {
        $count = 0;

        foreach ($recipients as $recipient) {
            $email = is_string($recipient) ? $recipient : ($recipient['email'] ?? null);
            $data  = is_array($recipient)  ? ($recipient['data']  ?? [])    : [];

            if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            try {
                $this->sendLater($email, $subject, $view, $data, $options);
                $count++;
            } catch (\Throwable $e) {
                Log::warning('MailService::sendToMany — échec', [
                    'email' => $email,
                    'view'  => $view,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $count;
    }

    /**
     * Envoi aux agents actifs (chunk pour la mémoire).
     */
    public function sendToAgents(
        string $subject,
        string $view,
        ?callable $dataBuilder = null,   // fn(Agent $agent) => array
        array $options = []
    ): int {
        $count = 0;

        Agent::query()
            ->where('statut', 'actif')
            ->whereHas('contacts', fn($q) => $q->whereNotNull('email_pro'))
            ->with(['contacts', 'affectationActuelle.direction', 'user'])
            ->chunkById(50, function ($agents) use (&$count, $subject, $view, $dataBuilder, $options) {

                foreach ($agents as $agent) {
                    $email = $agent->contacts?->email_pro;

                    if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        continue;
                    }

                    $data = $dataBuilder ? $dataBuilder($agent) : ['agent' => $agent];

                    try {
                        $this->sendLater($email, $subject, $view, $data, $options);
                        $count++;
                    } catch (\Throwable $e) {
                        Log::warning('MailService::sendToAgents — échec', [
                            'agent_id' => $agent->id,
                            'email'    => $email,
                            'error'    => $e->getMessage(),
                        ]);
                    }
                }
            });

        return $count;
    }

    // ============================================================
    //  INTERNE
    // ============================================================

    private function dispatch(
        string|array $to,
        string $subject,
        string $view,
        array  $data,
        array  $options,
        bool   $queue
    ): bool {
        try {
            $mailable = new GenericMail(
                sujet:         $subject,
                vueContenu:    $view,
                donnees:       $data,
                copies:        $options['cc']          ?? [],
                copiesCachees: $options['bcc']         ?? [],
                piecesJointes: $options['attachments'] ?? [],
                repondreA:     $options['reply_to']    ?? null,
            );

            if ($queue) {
                Mail::to($to)->queue($mailable);
            } else {
                Mail::to($to)->send($mailable);
            }

            return true;

        } catch (\Throwable $e) {
            Log::error('MailService::dispatch — échec', [
                'to'      => $to,
                'subject' => $subject,
                'view'    => $view,
                'queue'   => $queue,
                'error'   => $e->getMessage(),
            ]);

            return false;
        }
    }
}
