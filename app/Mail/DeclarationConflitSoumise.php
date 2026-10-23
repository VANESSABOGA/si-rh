<?php

namespace App\Mail;

use App\Models\Declaration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeclarationConflitSoumise extends Mailable
{
    use Queueable, SerializesModels;

    public Declaration $declaration;
    public ?string $role;

    /**
     * Create a new message instance.
     */
    public function __construct(Declaration $declaration, ?string $role = null)
    {
        $this->declaration = $declaration;
        $this->role = $role;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this
            ->subject(
                'Déclaration de conflit d’intérêts soumise - '
                . $this->declaration->reference
            )
            ->view('emails.conflit-soumise');
    }
}

