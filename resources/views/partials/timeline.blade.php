<div class="timeline">

    @forelse($historiques as $historique)

        <div class="timeline-item pb-4 position-relative">

            <div class="d-flex gap-3">

                <div class="flex-shrink-0">

                    <div class="avatar-sm">

                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">

                            <i class="ri-checkbox-circle-line"></i>

                        </div>

                    </div>

                </div>

                <div class="flex-grow-1">

                    <div class="d-flex justify-content-between">

                        <h6 class="fw-semibold mb-1">

                            {{ $historique->action }}

                        </h6>

                        <span class="text-muted small">

                            {{ $historique->created_at?->format('d/m/Y H:i') }}

                        </span>

                    </div>

                    @if($historique->commentaire)

                        <p class="text-muted mb-1">
                            {{ $historique->commentaire }}
                        </p>

                    @endif

                    @if($historique->user)

                        <small class="text-muted">

                            Par {{ $historique->user->name ?? 'Système RH' }}

                        </small>

                    @endif

                </div>

            </div>

        </div>

    @empty

        <div class="text-center py-4">

            <i class="ri-history-line fs-2 text-muted"></i>

            <p class="text-muted mt-2 mb-0">
                Aucun historique disponible.
            </p>

        </div>

    @endforelse

</div>