<div class="modal fade" id="modalCreateDocument" tabindex="-1" aria-labelledby="modalCreateLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('jmstore') }} " method="POST" enctype="multipart/form-data" class="modal-content">

            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <input type="hidden" name="document_id" id="document_id">
            <div class="modal-body">
                 <div class="mb-3">
                    <label for="type" class="form-label">Type</label>

                    <select name="type" id="type" class="form-control" required>
                        <option value="">-- Sélectionnez --</option>
                        <option value="deontologie">Code déontologie</option>
                        <option value="contrat">Contrat de travail</option>
                        <option value="bulletin">Bulletins</option>
                        <option value="convention">Convention</option>
                        <option value="cni">Carte nationale d'identité</option>
                        <option value="permis">Permis de conduire</option>
                        <option value="langue">Langue</option>
                        <option value="diplome">Diplome</option>
                        <option value="certificat">Certificat</option>
                        <option value="autres">Autre document</option>

                    </select>
                </div>
                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" id="titre" name="titre" class="form-control" required>
                </div>
               
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" ></textarea>
                </div>
                <div class="mb-3">
                    <label for="fichier" class="form-label">Fichier (PDF)</label>
                    <input type="file" name="fichier" id="fichier" class="form-control" accept=".pdf" required>
                </div>
                <input type="hidden" name="agent_id" id="agent_id" value="{{ Auth::user()->agent->id }}">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-primary" type="submit">Enregistrer</button>
            </div>
        </form>
    </div>
</div>



{{-- <div class="modal fade" id="modalEditDocument" tabindex="-1" aria-labelledby="modalCreateLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action=" " method="POST" enctype="multipart/form-data" class="modal-content">

            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <input type="hidden" name="document_id" id="document_id">
            <div class="modal-body">
                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" id="titre" name="titre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>

                    <select name="type" id="type" class="form-control" required>
                        <option value="">-- Sélectionnez --</option>
                        <option value="deontologie">Code déontologie</option>
                        <option value="contrat">Contrat de travail</option>
                        <option value="bulletin">Bulletins</option>
                        <option value="convention">Convention</option>
                        <option value="cni">Carte nationale d'identité</option>
                        <option value="permis">Permis de conduire</option>
                        <option value="langue">Langue</option>
                        <option value="diplome">Diplome</option>
                        <option value="certificat">Certificat</option>
                        <option value="autres">Autre document</option>

                    </select>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="fichier" class="form-label">Fichier (PDF)</label>
                    <input type="file" name="fichier" id="fichier" class="form-control" accept=".pdf"
                        required>
                    <div class="mb-3" id="fichier-existant-container" style="display: none;">
                        <label class="form-label">Fichier existant</label>
                        <p id="fichier-existant"></p>
                    </div>

                </div>
                <input type="hidden" name="agent_id" id="agent_id" value="{{ Auth::user()->agent->id }}">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-primary" type="submit">Enregistrer</button>
            </div>
        </form>
    </div>
</div> --}}

<div class="modal fade" id="modalEditDocument" tabindex="-1" aria-labelledby="modalCreateLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form  method="POST" action="{{ route('miseAJourDocuments', '') }}"  enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Modifier un document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <input type="hidden" name="document_id" id="document_id">

            <div class="modal-body">
                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" id="titre" name="titre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-control" required>
                        <option value="">-- Sélectionnez --</option>
                        <option value="deontologie">Code déontologie</option>
                        <option value="contrat">Contrat de travail</option>
                        <option value="bulletin">Bulletins</option>
                        <option value="convention">Convention</option>
                        <option value="cni">Carte nationale d'identité</option>
                        <option value="permis">Permis de conduire</option>
                        <option value="langue">Langue</option>
                        <option value="diplome">Diplome</option>
                        <option value="certificat">Certificat</option>
                        <option value="autres">Autre document</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
                </div>

                <!-- Champ optionnel certification -->
                <div class="mb-3">
                    <label for="certification" class="form-label">Certification</label>
                    <select name="certification" id="certification" class="form-control">
                        <option value="">-- Sélectionnez --</option>
                        <option value="1">Oui</option>
                        <option value="0">Non</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="fichier" class="form-label">Fichier (PDF)</label>
                    <input type="file" name="fichier" id="fichier" class="form-control" accept=".pdf">
                </div>
                <div class="mb-3" id="fichier-existant-container" style="display: none;">
                        <label class="form-label">Fichier existant</label>
                        <p id="fichier-existant"></p>
                    </div>

                <input type="hidden" name="agent_id" id="agent_id" value="{{ Auth::user()->agent->id }}">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
