<div class="modal fade" id="modalAddFamille" tabindex="-1" aria-labelledby="modalAddFamilleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('familles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAddFamilleLabel">Ajouter un membre de la famille</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom et prénoms</label>
                            <input type="text" name="nom_complet" class="form-control"  required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Date de naissance</label>
                            <input type="date" name="date_naissance" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lien de parenté</label>
                            <select name="lien_parente" class="form-control" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="enfant">Enfant</option>
                                <option value="conjoint">Conjoint(e)</option>
                                <option value="mere">Mère</option>
                                <option value="pere">Père</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Genre</label>
                            <select name="genre" class="form-control" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="masculin">Masculin</option>
                                <option value="féminin">Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Personne À charge</label>
                            <select name="a_charge" class="form-control" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="0">Oui</option>
                                <option value="1">Non</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">telephone</label>
                            <input type="text" name="telephone" class="form-control" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Document justificatif (PDF, JPG, PNG)</label>
                            <input type="file" name="piece_jointe" id="piece_jointe" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <input type="hidden" name="agent_id" value="{{ Auth::user()->agent->id }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
