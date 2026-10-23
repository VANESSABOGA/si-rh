<?php

namespace App\Mail;

use App\Models\Agent;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodeSignatureDeontologie extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * L'agent est passé explicitement (auparavant lu via auth() dans content(),
     * ce qui donnait null si l'email était mis en file d'attente).
     */
    public function __construct(
        public string $code,
        public int $dureeMinutes = 10,
        public ?Agent $agent = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Signature du Code de Déontologie — Code de vérification',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'onboarding.code-signature-deontologie',
            with: [
                'code'         => $this->code,
                'dureeMinutes' => $this->dureeMinutes,
                'agent'        => $this->agent,
            ],
        );
    }
}
