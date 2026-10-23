<div class="modal fade" id="competenceModal" tabindex="-1" aria-labelledby="competenceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('competences.store') }}" id="competenceForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="competenceModalLabel">Ajouter une Compétence</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="competence_id" id="competence_id">
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text" name="titre" id="titre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="niveau" class="form-label">Niveau</label>
                        <select name="niveau" id="niveau" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="debutant">Débutant</option>
                            <option value="intermediaire">Intermédiaire</option>
                            <option value="expert">Expert</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="technique">Technique</option>
                            <option value="langue">Langue</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date_obtention" class="form-label">Date d'obtention</label>
                        <input type="date" name="date_obtention" id="date_obtention" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="lieu_obtention" class="form-label">lieu_obtention</label>
                        <input type="text" name="lieu_obtention" id="lieu_obtention" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="certification" class="form-label">Certification</label>
                        <select name="certification" id="certification" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="1">OUI</option>
                            <option value="0">NON</option>
                        </select>
                    </div>
                    <input type="hidden" name="agent_id" value="{{ Auth::user()->agent->id }}">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </div>
        </form>
    </div>
</div>
