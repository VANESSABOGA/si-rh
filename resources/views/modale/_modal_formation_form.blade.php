<div class="modal fade" id="formationModal" tabindex="-1" aria-labelledby="formationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('formations.store') }}" enctype="multipart/form-data" id="formationForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formationModalLabel">Ajouter une Formation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="formation_id" id="formation_id">

                    <div class="mb-3">
                        <label for="titre" class="form-label">Intitulé de la formation</label>
                        <input type="text" name="titre" id="titre" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="organisme" class="form-label">Organisme formateur</label>
                        <input type="text" name="organisme" id="organisme" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_debut" class="form-label">Date de début</label>
                            <input type="date" name="date_debut" id="date_debut" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date_fin" class="form-label">Date de fin</label>
                            <input type="date" name="date_fin" id="date_fin" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="statut" class="form-label">Statut</label>
                        <select name="statut" id="statut" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="En cours">En cours</option>
                            <option value="terminé">terminé</option>
                            <option value="annulé">annulé</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="certification" class="form-label">Certification</label>
                        <select name="certification" id="certification" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="1">OUI</option>
                            <option value="0">NON</option>
                        </select>
                    </div>

                   
                    
                    <div class="mb-3">
                        <label for="numero_certificat" class="form-label">Numéro du certificat</label>
                        <input type="text" name="numero_certificat" id="numero_certificat" class="form-control">
                    </div>
                    

                    <!--div class="mb-3">
                        <label for="fichier_certificat" class="form-label">Fichier du certificat (PDF ou image)</label>
                        <input type="file" name="fichier_certificat" id="fichier_certificat" class="form-control"
                            accept=".pdf,image/*">
                        <div id="certificat-existant" class="mt-2 d-none">
                            <a href="#" id="lien-certificat" target="_blank"
                                class="btn btn-sm btn-outline-secondary">Voir le certificat existant</a>
                        </div>
                    </div-->

                    <input type="hidden" name="agent_id" value="{{ Auth::user()->agent->id }}">
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </div>
        </form>
    </div>
</div>

