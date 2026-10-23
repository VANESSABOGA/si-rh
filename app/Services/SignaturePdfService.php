<?php

namespace App\Services;


use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use Symfony\Component\Console\Output\Output;

class SignaturePdfService
{
    /**
     * Génère un PDF signé :
     *  - Ajoute une page de signature à la fin du PDF original
     *  - Retourne le chemin du nouveau fichier
     */




    public function genererPdfSigne(Document $document): string
    {
        $cheminOriginal = storage_path('app/public/' . $document->fichier);

        if (!file_exists($cheminOriginal)) {
            throw new \RuntimeException("PDF original introuvable : {$cheminOriginal}");
        }

        // 1. Générer la page de signature en HTML → PDF avec DomPDF
        // $pageSignature = Pdf::loadView('onboarding.pdf.page-signature', [
        //     'document' => $document,
        // ])->setPaper('A4', 'portrait')->output();

        $pageSignature = Pdf::loadView('onboarding.pdf.page-signature', [
            'document'      => $document,
            'agent'         => $document->agent,
            'dateSignature' => now()->format('d/m/Y'),
        ])
            ->setPaper('A4', 'portrait')
            ->setOption([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
                'isFontSubsettingEnabled' => true,
                'defaultFont'          => 'DejaVu Sans',
                'dpi'                  => 96,
                'margin_top'           => 0,
                'margin_bottom'        => 0,
                'margin_left'          => 0,
                'margin_right'         => 0,
            ])
            ->output();


        // 2. Sauvegarder temporairement la page de signature
        $cheminTempSignature = storage_path('app/temp/signature_' . $document->id . "_" . $document->agent_id . '.pdf');
        if (!is_dir(dirname($cheminTempSignature))) {
            mkdir(dirname($cheminTempSignature), 0755, true);
        }
        file_put_contents($cheminTempSignature, $pageSignature);

        // 3. Fusionner le PDF original + la page de signature avec FPDI
        $pdf = new Fpdi();

        // 3.1. Importer le PDF original
        $nbPagesOriginal = $pdf->setSourceFile($cheminOriginal);
        for ($i = 1; $i <= $nbPagesOriginal; $i++) {
            $templateId = $pdf->importPage($i);
            $size       = $pdf->getTemplateSize($templateId);

            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($templateId);
        }

        // 3.2. Importer la page de signature
        $nbPagesSignature = $pdf->setSourceFile($cheminTempSignature);
        for ($i = 1; $i <= $nbPagesSignature; $i++) {
            $templateId = $pdf->importPage($i);
            $size       = $pdf->getTemplateSize($templateId);

            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($templateId);
        }

        // 4. Sauvegarder le PDF final
        $nomFichierSigne = 'documents/signes/deontologie_' . $document->agent_id . '.pdf';
        $cheminComplet   = storage_path('app/public/' . $nomFichierSigne);

        if (!is_dir(dirname($cheminComplet))) {
            mkdir(dirname($cheminComplet), 0755, true);
        }

        $pdf->Output($cheminComplet, 'F');

        // 5. Nettoyage
        @unlink($cheminTempSignature);

        return $nomFichierSigne;
    }
}
