<?php

namespace App\Mail;

use App\Models\Agent;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BienvenueAgentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Documents statiques joints (chemins relatifs à public/).
     * Corrigé : les anciens noms (reglement_interieur.pdf, guide_dresscode.pdf)
     * n'existaient pas et faisaient échouer l'envoi.
     */
    private const DOCUMENTS_STATIQUES = [
        'documents/REGLEMENT-INTERIEUR.pdf' => 'Reglement_Interieur_Yako_Africa.pdf',
        'documents/Dress-CODE.pdf'          => 'Guide_Image_et_DressCode.pdf',
    ];

    /**
     * @param array $documents Chemins (disque "public") de documents propres à l'agent
     */
    public function __construct(public Agent $agent, public array $documents = []) {}

    public function envelope(): Envelope
    {
        // Les copies (Cc/Bcc) sont désormais configurées dans le .env
        // (SIRH_EMAILS_BIENVENUE_CC / SIRH_EMAILS_BIENVENUE_BCC) au lieu d'être codées en dur.
        return new Envelope(
            subject: 'Bienvenue chez Yako Africa Assurances Vie 🎉',
            cc: config('sirh.emails.bienvenue_cc', []),
            bcc: config('sirh.emails.bienvenue_bcc', []),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.bienvenue');
    }

    public function attachments(): array
    {
        $attachments = [];

        foreach (self::DOCUMENTS_STATIQUES as $chemin => $nom) {
            if (is_file(public_path($chemin))) {
                $attachments[] = Attachment::fromPath(public_path($chemin))->as($nom)->withMime('application/pdf');
            } else {
                Log::warning('BienvenueAgentMail — pièce jointe introuvable', ['chemin' => $chemin]);
            }
        }

        foreach ($this->documents as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                $attachments[] = Attachment::fromStorageDisk('public', $path)
                    ->as(basename($path))
                    ->withMime('application/pdf');
            }
        }

        return $attachments;
    }
}
