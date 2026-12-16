{{-- Documents PDF de la demande : visibles une fois validée par le N+1 et les RH --}}
@can('telechargerPdf', $demande)
    @php
        $libelleFormulaire = $demande->typeConge?->code === \App\Models\TypeConge::CP
            ? 'Demande de départ en congé'
            : 'Demande d\'autorisation d\'absence';
    @endphp
    <div class="ci-card">
        <div class="ci-card-header">
            <h6><i class="bx bxs-file-pdf"></i> Documents de la demande</h6>
        </div>
        <div class="ci-card-body">
            <p class="text-muted mb-3" style="font-size: .82rem;">
                Demande validée par le supérieur hiérarchique et les ressources humaines.
            </p>

            @foreach ([
                ['modele' => 'formulaire', 'titre' => $libelleFormulaire, 'detail' => 'Formulaire officiel Yako pré-rempli'],
                ['modele' => 'fiche',      'titre' => 'Fiche de congé',    'detail' => 'Récapitulatif et circuit de validation'],
            ] as $doc)
                <div class="d-flex align-items-center justify-content-between gap-2 py-2 {{ $loop->first ? '' : 'border-top' }}">
                    <div style="min-width: 0;">
                        <div class="fw-semibold" style="font-size: .85rem;">{{ $doc['titre'] }}</div>
                        <div class="text-muted" style="font-size: .75rem;">{{ $doc['detail'] }}</div>
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        <a href="{{ route('conges.pdf', ['demande' => $demande, 'modele' => $doc['modele']]) }}"
                           target="_blank" rel="noopener" class="ci-btn-outline" title="Consulter">
                            <i class="bx bx-show"></i>
                        </a>
                        <a href="{{ route('conges.pdf', ['demande' => $demande, 'modele' => $doc['modele'], 'telecharger' => 1]) }}"
                           class="ci-btn-outline" title="Télécharger">
                            <i class="bx bx-download"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endcan
