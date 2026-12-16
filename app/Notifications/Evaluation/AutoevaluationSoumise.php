<?php

namespace App\Notifications\Evaluation;

use App\Models\Evaluation\Fiche;

/** → N+1 (ou RH si la fiche n'a pas d'évaluateur) : l'autoévaluation est soumise, à lui d'évaluer. */
class AutoevaluationSoumise extends AbstractFicheNotification
{
    public function __construct(Fiche $fiche, public bool $sansEvaluateur = false)
    {
        parent::__construct($fiche);
    }

    protected function type(): string { return 'autoevaluation_soumise'; }
    protected function couleur(): string { return 'warning'; }
    protected function texteAction(): string { return $this->sansEvaluateur ? 'Désigner l\'évaluateur' : 'Évaluer le collaborateur'; }

    protected function titre(object $notifiable): string
    {
        return $this->sansEvaluateur ? 'Autoévaluation soumise, évaluateur à désigner' : 'Évaluation à réaliser';
    }

    protected function sujetMail(object $notifiable): string
    {
        return "Évaluation à réaliser — {$this->fiche->nom_complet}";
    }

    protected function message(object $notifiable): string
    {
        return $this->sansEvaluateur
            ? "{$this->fiche->nom_complet} a soumis son autoévaluation, mais sa fiche n'a pas d'évaluateur."
            : "{$this->fiche->nom_complet} a soumis son autoévaluation. Vous pouvez maintenant l'évaluer.";
    }
}
