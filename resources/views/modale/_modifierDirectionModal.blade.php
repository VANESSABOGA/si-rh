{{-- <div class="modal fade" id="modifierDepartementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white"
                style="background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));">
                <h5 class="modal-title fw-bold"><i class="bx bx-edit-alt me-2"></i> Modifier le Département</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="formModifierDepartement" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="modal_direction_id" class="form-label fw-semibold">Direction de rattachement</label>
                        <select name="id_direction" id="modal_direction_id" class="form-select" required>
                            @foreach ($directions ?? [] as $direction)
                                <option value="{{ $direction->id }}">{{ $direction->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modal_libelle_departement" class="form-label fw-semibold">Nom du
                            Département</label>
                        <input type="text" name="libelle" id="modal_libelle_departement" class="form-control"
                            required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-2"
                        data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-yako">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div> --}}

<div class="modal fade" id="modifierDirectionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white"
                style="background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));">
                <h5 class="modal-title fw-bold"><i class="bx bx-edit-alt me-2"></i> Modifier la Direction</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="formModifierDirection" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="modal_code_direction" class="form-label fw-semibold">Code Direction</label>
                        <input type="text" name="code" id="modal_code_direction" class="form-control"
                            placeholder="Ex: DAF, DSI..." required>
                    </div>
                    <div class="mb-3">
                        <label for="modal_libelle_direction" class="form-label fw-semibold">Nom de la
                            Direction</label>
                        <input type="text" name="libelle" id="modal_libelle_direction" class="form-control"
                            required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-2"
                        data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-yako">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>