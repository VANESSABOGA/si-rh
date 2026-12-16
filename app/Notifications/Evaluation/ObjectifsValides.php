<?php

namespace App\Notifications\Evaluation;

use App\Models\Evaluation\Fiche;

/** → collaborateur (et RH, dans l'application seulement) : les objectifs sont validés et verrouillés. */
class ObjectifsValides extends AbstractFicheNotification
{
    public function __construct(Fiche $fiche, public bool $pourRh = false)
    {
        parent::__construct($fiche);
    }

    protected function type(): string { return $this->pourRh ? 'objectifs_valides_rh' : 'objectifs_valides'; }
    protected function couleur(): string { return 'success'; }
    protected function envoyerParMail(object $notifiable): bool { return ! $this->pourRh; }
    protected function envoyerParPush(object $notifiable): bool { return ! $this->pourRh; }

    protected function titre(object $notifiable): string
    {
        return $this->pourRh ? 'Objectifs validés' : 'Vos objectifs sont validés';
    }

    protected function message(object $notifiable): string
    {
        return $this->pourRh
            ? "Les objectifs {$this->fiche->campagne?->exercice} de {$this->fiche->nom_complet} ont été validés par son N+1."
            : "Votre N+1 a validé vos objectifs {$this->fiche->campagne?->exercice}. Ils sont désormais verrouillés.";
    }
}
