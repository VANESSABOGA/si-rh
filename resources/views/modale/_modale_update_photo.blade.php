<!-- Modal mise à jour photo -->
<div class="modal fade" id="updatePhotoModal" tabindex="-1" aria-labelledby="updatePhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="updatePhotoModalLabel">Modifier la photo de l'agent</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Fermer"></button>
            </div>
            <form action="{{ route('agents.update_photo', $agent->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="photoAgent" class="form-label">Choisir une nouvelle photo (JPEG ou
                            PNG)</label>
                        <input type="file" name="photoAgent" id="photoAgent" class="form-control"
                            accept="image/jpeg,image/png" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-image"></i> Mettre à
                        jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
