<div class="modal fade" id="competenceModalEdit" tabindex="-1" aria-labelledby="competenceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('competences.update', $competence->id) }}" id="competenceForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="competenceModalLabel">Modifier Compétence</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="competence_id" id="competence_id">
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre</label>
                        <input type="text" name="titre" id="titre" class="form-control"
                            value="{{ $competence->titre ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="niveau" class="form-label">Niveau</label>
                        <select name="niveau" id="niveau" value="{{ $competence->niveau ?? '' }}"
                            class="form-select" required>
                            <option value="debutant" @if ($competence->niveau == 'debutant') selected @endif>Débutant</option>
                            <option value="intermediaire" @if ($competence->niveau == 'intermediaire') selected @endif>
                                Intermédiaire</option>
                            <option value="expert" @if ($competence->niveau == 'expert') selected @endif>Expert</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="technique" @if ($competence->type == 'technique') selected @endif>Technique</option>
                            <option value="langue" @if ($competence->type == 'langue') selected @endif>Langue</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date_obtention" class="form-label">Date d'obtention</label>
                        <input type="date" name="date_obtention" id="date_obtention"
                            value="{{ $competence->date_obtention ?? '' }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="lieu_obtention" class="form-label">lieu_obtention</label>
                        <input type="text" name="lieu_obtention" id="lieu_obtention"
                            value="{{ $competence->lieu_obtention ?? '' }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $competence->description ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="certification" class="form-label">Certification</label>
                        <select name="certification" id="certification" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="1" @if ($competence->certification == '1') selected @endif>OUI</option>
                            <option value="0" @if ($competence->certification == '0') selected @endif>NON</option>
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
