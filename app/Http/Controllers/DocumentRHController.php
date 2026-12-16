<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentRHController extends Controller
{
    /**
     * Catalogue des documents (fichiers dans public/documents).
     */
    private function catalogue(): array
    {
        return [
            'reglement-interieur' => [
                'titre'       => 'Règlement intérieur',
                'fichier'     => 'REGLEMENT-INTERIEUR.pdf',
                'description' => 'Horaires de travail, respect des locaux et consignes générales de l\'entreprise.',
                'icone'       => 'bx-building-house',
                'categorie' => 'officiel'
            ],
            'dress-code' => [
                'titre'       => 'Dress code',
                'fichier'     => 'Dress-CODE.pdf',
                'description' => 'Règles de tenue vestimentaire et d\'image de marque.',
                'icone'       => 'bx-closet',
                'categorie' => 'officiel'
            ],
            'manuel-procedures' => [
                'titre'       => 'Manuel de procédures',
                'fichier'     => 'MANUEL_PROCEDURES_ADMINISTRATIVES_TECHNIQUES_COMPTABLES.pdf',
                'description' => 'Procédures administratives, techniques et comptables.',
                'icone'       => 'bx-book-content',
                'categorie' => 'procedure'
            ],
            'annuaire' => [
                'titre'       => 'Annuaire téléphonique',
                'fichier'     => 'ANNUAIRE TELEPHONIQUE YAKO AFRICA.pdf',
                'description' => 'Contacts téléphoniques de Yako Africa.',
                'icone'       => 'bx-phone-call',
                'categorie' => 'officiel'
            ],
            'charte-yako' => [
                'titre'       => 'Charte Yako',
                'fichier'     => 'charte-yako-africa.pdf',
                'description' => 'Charte de l\'entreprise et valeurs fondamentales.',
                'icone'       => 'bx-book',
                'categorie' => 'officiel'
            ],
            'deontologie' => [
                'titre'       => 'Manuel code de déontologie',
                'fichier'     => 'code_deontologie_YAKOAFRICA.pdf',
                'description' => 'Règles éthiques et professionnelles à respecter.',
                'icone'       => 'bx-award',
                'categorie' => 'procedure'
            ],
            'autorisation-absence' => [
                'titre'       => 'Fiche d\'autorisation d\'absence',
                'fichier'     => 'FICHES-D-AUTORISATION-ABSENCE-YAKO.pdf',
                'description' => '',
                'icone'       => 'bx-shield-quarter',
                'categorie' => 'rh'
            ],

        ];
    }

    /**
     * Retourne le document + son chemin, ou 404 si inconnu / fichier absent.
     */
    private function trouver(string $slug): array
    {
        $doc = $this->catalogue()[$slug] ?? null;
        abort_if(!$doc, 404);

        $doc['slug'] = $slug;
        $doc['chemin'] = public_path('documents/' . $doc['fichier']);
        abort_unless(is_file($doc['chemin']), 404, 'Document introuvable.');

        return $doc;
    }

    public function index()
    {
        $documents = collect($this->catalogue())->map(function ($doc, $slug) {
            $doc['slug'] = $slug;
            $doc['disponible'] = is_file(public_path('documents/' . $doc['fichier']));
            return $doc;
        });

        return view('documents.index', compact('documents'));
    }

    public function show(string $slug)
    {
        $document = $this->trouver($slug);
        $documents = $this->catalogue();

        return view('documents.show', compact('document', 'documents'));
    }

    public function nouvelleArrivant()
    {
        $documents = $this->catalogue();

        return view('nouvel-arrivant', compact('documents'));
    }

    // Flux PDF affiché dans le lecteur (iframe)
    public function fichier(string $slug)
    {
        $doc = $this->trouver($slug);

        return response()->file($doc['chemin'], [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $doc['fichier'] . '"',
        ]);
    }

    public function telecharger(string $slug)
    {
        $doc = $this->trouver($slug);

        return response()->download($doc['chemin'], $doc['fichier']);
    }


    public function coffreAgent(): View
    {
        $agent = auth()->user()?->agent;

        if (! $agent) {
            abort(403, "Aucun agent rattaché à ce compte.");
        }

        // ============================================================
        // 1. Charger TOUS les documents de l'agent
        // ============================================================
        $documents = $agent->documents()
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($d) {
                return [
                    'id'            => $d->id,
                    'libelle'       => $d->libelle ?? $d->nom ?? $d->type_document ?? 'Document',
                    'type_document' => $d->type_document ?? 'autre',
                    'categorie'     => $this->categoriserDocument($d->type_document ?? 'autre'),
                    'statut'        => $d->statut ?? 'disponible',
                    'date_ajout'    => $d->created_at?->format('d/m/Y'),
                    'date_ajout_iso' => $d->created_at?->toIso8601String(),
                    'taille'        => $d->fichier && Storage::exists($d->fichier)
                        ? $this->formatTaille(Storage::size($d->fichier))
                        : null,
                    'extension'     => $d->fichier
                        ? strtolower(pathinfo($d->fichier, PATHINFO_EXTENSION))
                        : null,
                    'url'           => $d->fichier ? route('coffre.agent.coffre.show', $d->id) : null,
                    'url_download'  => $d->fichier
                        ? route('coffre.agent.coffre.download', $d->id)
                        : null,
                ];
            });

        // ============================================================
        // 2. Grouper par catégorie
        // ============================================================
        $documentsParCategorie = $documents->groupBy('categorie');

        // ============================================================
        // 3. Statistiques
        // ============================================================
        $stats = [
            'total'     => $documents->count(),
            'categories' => $documentsParCategorie->count(),
            'signes'    => $documents->where('statut', 'signe')->count(),
            'recent'    => $documents->where('date_ajout_iso', '>=', now()->subDays(30)->toIso8601String())->count(),
        ];

        // ============================================================
        // 4. Labels des catégories
        // ============================================================
        $categories = [
            'contrat'      => ['label' => 'Contrats',           'icon' => 'bx-file-blank',    'color' => '#0d6efd'],
            'identite'     => ['label' => 'Pièces d\'identité', 'icon' => 'bx-id-card',       'color' => '#198754'],
            'diplome'      => ['label' => 'Diplômes',           'icon' => 'bx-award',         'color' => '#f59e0b'],
            'paie'         => ['label' => 'Fiches de paie',     'icon' => 'bx-money',         'color' => '#dc3545'],
            'deontologie'  => ['label' => 'Code de déontologie', 'icon' => 'bx-check-shield',  'color' => '#033f1f'],
            'attestation'  => ['label' => 'Attestations',       'icon' => 'bx-file',          'color' => '#6f42c1'],
            'administratif' => ['label' => 'Administratif',      'icon' => 'bx-folder',        'color' => '#64748b'],
            'autre'        => ['label' => 'Autres',             'icon' => 'bx-file-blank',    'color' => '#94a3b8'],
        ];

        return view('pages.admins.coffre-agent', compact(
            'agent',
            'documents',
            'documentsParCategorie',
            'stats',
            'categories'
        ));
    }

    /**
     * Détermine la catégorie d'un document selon son type.
     */
    private function categoriserDocument(string $type): string
    {
        $type = strtolower($type);

        return match (true) {
            str_contains($type, 'contrat')       => 'contrat',
            str_contains($type, 'identite')      => 'identite',
            str_contains($type, 'cni'),
            str_contains($type, 'passeport')     => 'identite',
            str_contains($type, 'diplome'),
            str_contains($type, 'certificat')    => 'diplome',
            str_contains($type, 'paie'),
            str_contains($type, 'salaire')       => 'paie',
            str_contains($type, 'deontologie')   => 'deontologie',
            str_contains($type, 'attestation')   => 'attestation',
            default                              => 'autre',
        };
    }

    /**
     * Formate une taille en octets → "1,2 Mo".
     */
    private function formatTaille(int $bytes): string
    {
        if ($bytes < 1024) return $bytes . ' o';
        if ($bytes < 1024 * 1024) return round($bytes / 1024, 1) . ' Ko';
        return round($bytes / (1024 * 1024), 1) . ' Mo';
    }


    /**
     * Affiche un document du coffre dans le navigateur (PDF, image).
     */
    public function showDocument(Document $document)
    {
        $this->verifierProprietaire($document);

        return Storage::response($document->fichier, basename($document->fichier));
    }

    /**
     * Télécharge un document du coffre.
     */
    public function downloadDocument(Document $document)
    {
        $this->verifierProprietaire($document);

        return Storage::download($document->fichier, basename($document->fichier));
    }

    /**
     * Seul le propriétaire du document y a accès, et le fichier doit exister.
     */
    private function verifierProprietaire(Document $document): void
    {
        $agent = auth()->user()?->agent;

        abort_if(! $agent || (int) $document->agent_id !== (int) $agent->id, 403);
        abort_if(! $document->fichier || ! Storage::exists($document->fichier), 404, 'Fichier introuvable.');
    }
}
