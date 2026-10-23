<?php

namespace App\Mail;


use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DocumentSigneAgent extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Document $document,
        public string $cheminPdfSigne
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre Code de Déontologie signé — YAKO AFRICA',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.document-signe-agent',
            with: [
                'document' => $this->document,
                'agent'    => $this->document->agent,
            ],
        );
    }

    public function attachments(): array
    {
        $cheminComplet = storage_path('app/public/' . $this->cheminPdfSigne);

        if (!file_exists($cheminComplet)) {
            return [];
        }

        $nomFichier = 'Code_Deontologie_Signe_'
            . ($this->document->matricule_signataire ?? 'agent')
            . '.pdf';

        return [
            Attachment::fromPath($cheminComplet)
                ->as($nomFichier)
                ->withMime('application/pdf'),
        ];
    }
}
