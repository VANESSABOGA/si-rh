<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable générique : un sujet + une vue de contenu insérée dans le gabarit YAKO.
 *
 * Correction : les anciennes propriétés typées ($to, $subject, $view, $cc, $bcc,
 * $attachments, $replyTo) redéfinissaient celles de Mailable → erreur fatale PHP.
 * Elles sont renommées. Le destinataire principal est fourni par Mail::to().
 */
class GenericMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    /**
     * @param string       $sujet         Objet de l'email
     * @param string       $vueContenu    Vue Blade du corps (ex : 'emails.contenus.campagne-lancee')
     * @param array        $donnees       Variables passées à la vue
     * @param array        $copies        Cc
     * @param array        $copiesCachees Bcc
     * @param array        $piecesJointes [['path' => '/...', 'name' => '...', 'mime' => '...'], ...]
     * @param string|null  $repondreA     Adresse de réponse
     */
    public function __construct(
        public string  $sujet,
        public string  $vueContenu,
        public array   $donnees = [],
        public array   $copies = [],
        public array   $copiesCachees = [],
        public array   $piecesJointes = [],
        public ?string $repondreA = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            cc: $this->copies,
            bcc: $this->copiesCachees,
            replyTo: $this->repondreA ? [$this->repondreA] : [],
            subject: $this->sujet,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.layouts.base',
            with: array_merge($this->donnees, ['contentView' => $this->vueContenu]),
        );
    }

    public function attachments(): array
    {
        return collect($this->piecesJointes)
            ->filter(fn ($att) => ! empty($att['path']) && is_file($att['path']))
            ->map(function ($att) {
                $piece = Attachment::fromPath($att['path'])->as($att['name'] ?? basename($att['path']));

                return ! empty($att['mime']) ? $piece->withMime($att['mime']) : $piece;
            })
            ->values()
            ->all();
    }
}
