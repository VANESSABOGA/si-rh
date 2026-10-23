<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodeVerificationInscription extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public int $dureeMinutes = 10,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre code de vérification SI-RH');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.code-verification-inscription');
    }
}
