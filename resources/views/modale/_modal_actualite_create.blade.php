<div class="modal fade" id="modalCreateActualite" tabindex="-1" aria-labelledby="modalCreateLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('actualites.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">

            @csrf

            <div class="modal-header">
                <h5 class="modal-title" id="modalCreateLabel">Nouvelle actualité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <input type="hidden" name="actualite_id" id="actualite_id">

            <div class="modal-body">

                <div class="mb-3">
                    <label for="titre" class="form-label">Titre de l’actualité <span
                            class="text-danger">*</span></label>
                    <input type="text" id="titre" name="titre" class="form-control"
                        placeholder="Ex: Lancement de la campagne 2025" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description (facultatif)</label>
                    <textarea name="description" id="description" class="form-control" rows="4"
                        placeholder="Ajoutez une brève description..."></textarea>
                </div>

                <div class="mb-3">
                    <label for="fichier" class="form-label">Fichier à joindre <span
                            class="text-danger">*</span></label>
                    <input type="file" name="fichier" id="fichier" class="form-control"
                        accept=".pdf, .png, .jpg, .jpeg, .mp4, .mov" required>
                    <small class="form-text text-muted">Max: 5 Mo | Formats autorisés : PDF, JPG, PNG, MP4, MOV</small>
                    <div id="preview" class="mt-2"></div>
                    <div id="fileError" class="text-danger mt-1"></div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="datePublication" class="form-label">Date de publication</label>
                        <input name="datePublication" id="datePublication" class="form-control" type="date">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="heurePublication" class="form-label">Heure de publication</label>
                        <input name="heurePublication" id="heurePublication" class="form-control" type="time">
                    </div>
                </div>

                <input type="hidden" name="agent_id" id="agent_id" value="{{ Auth::user()->agent->id }}">
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-primary" type="submit" id="submitBtn">
                    <i class="fas fa-save me-1"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>




<!-- MODAL D'ÉDITION D'ACTUALITÉ -->
<div class="modal fade" id="modalEditActualiteActualite" tabindex="-1" aria-labelledby="modalEditActualiteLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="" enctype="multipart/form-data" class="modal-content" id="formEditActualite">
            @csrf
            @method('POST')

            <div class="modal-header">
                <h5 class="modal-title">Modifier l’actualité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="actualite_id" id="edit_actualite_id">
                <input type="hidden" name="agent_id" value="{{ Auth::user()->agent->id }}">

                <div class="mb-3">
                    <label for="edit_titre" class="form-label">Titre</label>
                    <input type="text" name="titre" id="edit_titre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="edit_description" class="form-label">Description</label>
                    <textarea name="description" id="edit_description" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-3">
                    <label for="edit_fichier" class="form-label">Changer le fichier (facultatif)</label>
                    <input type="file" name="fichier" id="edit_fichier" class="form-control"
                        accept=".pdf, .png, .jpg, .jpeg, .mp4, .mov">
                    <div id="edit_preview" class="mt-2"></div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="edit_datePublication" class="form-label">Date de publication</label>
                        <input name="datePublication" id="edit_datePublication" class="form-control" type="date">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="edit_heurePublication" class="form-label">Heure de publication</label>
                        <input name="heurePublication" id="edit_heurePublication" class="form-control"
                            type="time">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-save me-1"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>


<script>
    document.getElementById('fichier').addEventListener('change', function() {
        const file = this.files[0];
        const preview = document.getElementById('preview');
        const error = document.getElementById('fileError');
        const submitBtn = document.getElementById('submitBtn');

        preview.innerHTML = '';
        error.textContent = '';
        submitBtn.disabled = false;

        if (file) {
            const maxSize = 5 * 1024 * 1024; // 5 Mo

            if (file.size > maxSize) {
                error.textContent = "Le fichier dépasse la taille maximale de 5 Mo.";
                submitBtn.disabled = true;
                return;
            }

            const fileType = file.type;

            if (fileType.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.maxWidth = "100%";
                img.style.maxHeight = "200px";
                preview.appendChild(img);
            } else if (fileType === "application/pdf") {
                const iframe = document.createElement('iframe');
                iframe.src = URL.createObjectURL(file);
                iframe.width = "100%";
                iframe.height = "200";
                preview.appendChild(iframe);
            } else if (fileType.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = URL.createObjectURL(file);
                video.controls = true;
                video.width = 300;
                preview.appendChild(video);
            } else {
                error.textContent = "Format de fichier non supporté.";
                submitBtn.disabled = true;
            }
        }
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.btn-edit-actualite');
    const form = document.getElementById('formEditActualite');

    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const titre = button.dataset.titre;
            const description = button.dataset.description;
            const date = button.dataset.date;
            const heure = button.dataset.heure;
            const url = button.dataset.updateUrl;

            // Set form action
            form.action = url;

            // Remplir les champs
            document.getElementById('edit_actualite_id').value = id;
            document.getElementById('edit_titre').value = titre;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_datePublication').value = date;
            document.getElementById('edit_heurePublication').value = heure;
        });
    });

    // Aperçu fichier (édition)
    document.getElementById('edit_fichier').addEventListener('change', function () {
        const file = this.files[0];
        const preview = document.getElementById('edit_preview');
        preview.innerHTML = '';

        if (file) {
            const type = file.type;

            if (type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.maxWidth = "100%";
                img.style.maxHeight = "200px";
                preview.appendChild(img);
            } else if (type === 'application/pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = URL.createObjectURL(file);
                iframe.width = "100%";
                iframe.height = "200";
                preview.appendChild(iframe);
            } else if (type.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = URL.createObjectURL(file);
                video.controls = true;
                video.width = 300;
                preview.appendChild(video);
            }
        }
    });
});
</script>
