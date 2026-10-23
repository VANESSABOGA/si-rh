<div class="modal fade" id="modifierServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header text-white"
                style="background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));">

                <h5 class="modal-title fw-bold">
                    <i class="bx bx-edit-alt me-2"></i>
                    Modifier le Service
                </h5>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <form id="formModifierService" method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body p-4">
                    {{-- Département --}}
                    <div class="mb-3">
                        <label for="modal_departement_id_service" class="form-label fw-semibold">
                            Département de rattachement
                        </label>

                        <select name="departement_id" id="modal_departement_id_service" class="form-select" required>
                            @foreach ($departements ?? [] as $departement)
                                <option value="{{ $departement->id }}">
                                    {{ $departement->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Libellé --}}
                    <div class="mb-3">
                        <label for="modal_libelle_service" class="form-label fw-semibold">
                            Nom du Service
                        </label>
                        <input type="text" name="libelle" id="modal_libelle_service" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-2" data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button type="submit" class="btn btn-yako">
                        <i class="bx bx-save me-1"></i>
                        Mettre à jour
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
