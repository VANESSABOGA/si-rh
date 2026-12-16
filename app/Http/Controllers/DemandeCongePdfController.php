<?php

namespace App\Http\Controllers;

use App\Models\DemandeConge;
use App\Services\DemandeCongePdfService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Consultation / téléchargement des PDF d'une demande de congé validée :
 *   ?modele=fiche (défaut) → fiche récapitulative SI-RH
 *   ?modele=formulaire     → formulaire officiel Yako pré-rempli
 * Accès : le demandeur, son N+1 (validateur ou actuel), le RH validateur, les rôles rh/admin.
 */
class DemandeCongePdfController extends Controller
{
    public function __invoke(Request $request, DemandeConge $demande, DemandeCongePdfService $pdf): Response
    {
        $this->authorize('telechargerPdf', $demande);

        $modele      = $pdf->modele($request->query('modele'));
        $disposition = $request->boolean('telecharger') ? 'attachment' : 'inline';

        return response($pdf->contenu($demande, $modele), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $pdf->nomFichier($demande, $modele) . '"',
            'Cache-Control'       => 'private, no-store',
        ]);
    }
}
