<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="modaleFormationUpdate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('formations.update', $formation->id) }}" id="competenceForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modifier Formation</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="formation_id" id="formation_id">

                    <div class="mb-3">
                        <label for="titre" class="form-label">Intitulé de la formation</label>
                        <input type="text" name="titre" id="titre" class="form-control" value="{{ $formation->titre ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="organisme" class="form-label">Organisme formateur</label>
                        <input type="text" name="organisme" id="organisme" class="form-control" value="{{ $formation->organisme ?? '' }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_debut" class="form-label">Date de début</label>
                            <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ $formation->date_debut ?? '' }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date_fin" class="form-label">Date de fin</label>
                            <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ $formation->date_fin ?? '' }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="statut" class="form-label">Statut</label>
                        <select name="statut" id="statut" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="En cours" @if ($formation->statut == 'En cours') selected @endif >En cours</option>
                            <option value="terminé" @if ($formation->statut == 'terminé') selected @endif>terminé</option>
                            <option value="annulé" @if ($formation->statut == 'annulé') selected @endif>annulé</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="certification" class="form-label">Certification</label>
                        <select name="certification" id="certification" class="form-select" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="1" @if ($formation->certification == '1') selected @endif>OUI</option>
                            <option value="0" @if ($formation->certification == '0') selected @endif>NON</option>
                        </select>
                    </div>



                    <div class="mb-3">
                        <label for="numero_certificat" class="form-label">Numéro du certificat</label>
                        <input type="text" name="numero_certificat" id="numero_certificat" class="form-control" value="{{ $formation->numero_certificat ?? '' }}">
                    </div>

                    <input type="hidden" name="agent_id" value="{{ Auth::user()->agent->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>
            </div>
        </form>
    </div>
</div>
