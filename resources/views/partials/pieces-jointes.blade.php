@if ($piecesJointes->count())

    <div class="list-group list-group-flush">

        @foreach ($piecesJointes as $piece)
            <div class="list-group-item px-0">

                <div class="d-flex align-items-center justify-content-between">

                    <div class="d-flex align-items-center gap-3">

                        <div class="avatar-sm">

                            <div class="avatar-title bg-danger-subtle text-danger rounded-circle">

                                <i class="ri-file-pdf-2-line"></i>

                            </div>

                        </div>

                        <div>

                            <div class="fw-semibold">
                                {{ $piece->nom_original }}
                            </div>

                            <small class="text-muted">

                                {{ number_format($piece->taille / 1024, 1) }} Ko

                            </small>
                            {{-- Personne ayant traité la demande --}}
                            @if ($demande->traitePar)
                                <small class="text-muted d-block mt-1">
                                    <i class="ri-user-line me-1"></i>
                                    Traité par :
                                    <span class="fw-semibold">
                                        {{ $demande->traitePar->name }}
                                    </span>
                                </small>
                            @endif

                        </div>

                    </div>

                    <a href="{{ route('mes-demandes-rh.pieces.download', $piece->uuid) }}" class="btn btn-sm btn-light">

                        <i class="ri-download-2-line"></i>

                    </a>

                </div>

            </div>
        @endforeach

    </div>
@else
    <div class="text-center py-4">

        <i class="ri-attachment-2 fs-2 text-muted"></i>

        <p class="text-muted mt-2 mb-0">
            Aucun document associé à cette demande.
        </p>

    </div>

@endif
