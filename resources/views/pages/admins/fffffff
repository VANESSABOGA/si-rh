<div class="modal fade" id="agentModal" tabindex="-1" aria-labelledby="editAgentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form action="{{ route('agents.update', $agent->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary" id="editAgentModalLabel">
                    Modifier les informations de l'agent
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <div class="row g-4">

                    {{-- Informations personnelles --}}
                    <div class="col-md-7">
                        <h6 class="text-dark border-bottom pb-2">Informations personnelles</h6>

                        <div class="mb-2" hidden>
                            <label class="form-label">ID Agent</label>
                            <input type="text" class="form-control" name="identifiant_agent"
                                value="{{ old('identifiant_agent', Auth::user()->agent->identifiant_agent) }}" readonly>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-control" name="nom"
                                value="{{ old('nom', Auth::user()->agent->nom )  ?? '' }} ">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Prenoms</label>
                            <input type="text" class="form-control" name="prenom"
                                value="{{ old('prenom', Auth::user()->agent->prenom ) ?? ''}}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Date de naissance</label>
                            <input type="date" class="form-control" name="date_naissance"
                                value="{{ old('date_naissance', Auth::user()->agent->date_naissance?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Lieu de naissance</label>
                            <input type="text" class="form-control" name="lieu_naissance"
                                value="{{ old('lieu_naissance', Auth::user()->agent->lieu_naissance) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nationalité</label>
                            <select name="nationalite" id="nationalite" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="ivoirienne" @if (Auth::user()->agent->nationalite == 'ivoirienne') selected @endif>
                                    Ivoirienne</option>
                                <option value="autres" @if (Auth::user()->agent->nationalite == 'autres') selected @endif>Autre
                                    nationnalité</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Situation Matrimoniale</label>
                            <select name="situation_familiale" id="situation_familiale" class="form-select">
                                <option value="">-- Sélectionnez --</option>
                                <option value="celibataire" @if (Auth::user()->agent->situation_familiale == 'celibataire') selected @endif>
                                    Célibataire
                                </option>
                                <option value="marie(e)" @if (Auth::user()->agent->situation_familiale == 'marie(e)') selected @endif>Marié(e)
                                </option>
                                <option value="divorce(e)" @if (Auth::user()->agent->situation_familiale == 'divorce(e)') selected @endif>Divorcé(e)
                                </option>
                                <option value="veuf(ve)" @if (Auth::user()->agent->situation_familiale == 'veuf(ve)') selected @endif>Veuf(ve)
                                </option>
                            </select>
                        </div>
                        
                    </div>

                    {{-- Coordonnées --}}
                    <div class="col-md-5">
                        <h6 class="text-dark border-bottom pb-2">Coordonnées</h6>
                        <div class="mb-2">
                            <label class="form-label">Téléphone Professionnel</label>
                            <input type="text" class="form-control" name="telephone"
                                value="{{ old('telephone', Auth::user()->agent->telephone) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Téléphone Personnel </label>
                            <input type="number" class="form-control" name="telephone_perso"
                                value="{{ old('telephone_perso', Auth::user()->agent->telephone_perso) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Whatsapp</label>
                            <input type="number" class="form-control" name="whatsapp"
                                value="{{ old('whatsapp', Auth::user()->agent->whatsapp) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email"
                                value="{{ old('email', Auth::user()->agent->email) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Adresse</label>
                            <input type="text" class="form-control" name="adresse"
                                value="{{ old('adresse', Auth::user()->agent->adresse) }}">
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Adresse Professionnelle</label>


                            <select name="lieu_professionnel" id="lieu_professionnel" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="Immeuble pacifique" @if (Auth::user()->agent->lieu_professionnel == 'Immeuble pacifique') selected @endif>
                                    Immeuble pacifique
                                </option>
                                <option value="Immeuble woodin" @if (Auth::user()->agent->lieu_professionnel == 'Immeuble woodin') selected @endif>
                                    Immeuble woodin
                                </option>
                                <option value="Autres" @if (Auth::user()->agent->lieu_professionnel == 'Autres') selected @endif>Autres lieu
                                </option>

                            </select>
                        </div>


                    </div>



                    {{-- Informations professionnelles --}}
                    <div class="col-md-5">
                        <h6 class="text-dark border-bottom pb-2">Professionnelles</h6>
                        <div class="mb-2">
                            <label class="form-label">Date d'embauche</label>
                            <input type="date" class="form-control" name="date_embauche"
                                value="{{ old('date_embauche', Auth::user()->agent->date_embauche?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Direction</label>

                            <select name="direction" id="direction" class="form-select">
                                <option value="">-- Sélectionnez --</option>
                                <option value="DG" @if (Auth::user()->agent->direction == 'Direction Generale') selected @endif>
                                    Direction
                                    Générale
                                </option>
                                <option value="DTA" @if (Auth::user()->agent->direction == 'DTA') selected @endif>Direction
                                    Technique et Actuariat
                                </option>
                                <option value="DDC" @if (Auth::user()->agent->direction == 'DDC') selected @endif>Direction du
                                    Developpement Commerciale
                                </option>
                                <option value="DSI" @if (Auth::user()->agent->direction == 'DSI') selected @endif>Direction
                                    des Systèmes D'Informations
                                </option>
                                <option value="DFC" @if (Auth::user()->agent->direction == 'DFC') selected @endif>Direction
                                    Financière et Comptable
                                </option>
                                <option value="DRH" @if (Auth::user()->agent->direction == 'DRH') selected @endif>Direction
                                    des Resources Humaines
                                </option>
                                <option value="Autres" @if (Auth::user()->agent->direction == 'Autres') selected @endif>Autre
                                    Direction
                                </option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Departement</label>
                            <input type="text" class="form-control" name="service"
                                value="{{ old('service', Auth::user()->agent->service) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Poste</label>
                            <input type="text" class="form-control" name="poste"
                                value="{{ old('poste', Auth::user()->agent->poste) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">A propos de moi</label>
                            <textarea class="form-control" name="about_me" rows="4" placeholder="Parlez-nous de vous...">{{ old('about_me', Auth::user()->agent->about_me) }}</textarea>

                        </div>
                    </div>

                    {{-- Administratif --}}
                    <div class="col-md-7">
                        <h6 class="text-dark border-bottom pb-2">Administratif</h6>
                        <div class="mb-2">
                            <label class="form-label">Matricule</label>
                            <input type="text" class="form-control" name="matricule"
                                value="{{ old('matricule', Auth::user()->agent->matricule) }}" readonly>
                        </div>


                        <h6 class="text-dark border-bottom pb-2">Coordonnées En Cas d'urgence</h6>

                        {{-- <div class="mb-2">
                            <label class="form-label">Adresse du domicile</label>
                            <input type="text" class="form-control" name="adresse"
                                value="{{ old('adresse', Auth::user()->agent->adresse) }}">
                        </div> --}}
                        <div class="mb-2">
                            <label class="form-label">Contact d'urgence - Nom</label>
                            <input type="text" class="form-control" name="contact_urgence_nom"
                                value="{{ old('contact_urgence_nom', Auth::user()->agent->contact_urgence_nom) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Contact d'urgence - Téléphone</label>
                            <input type="text" class="form-control" name="contact_urgence_telephone"
                                value="{{ old('contact_urgence_telephone', Auth::user()->agent->contact_urgence_telephone) }}">
                        </div>
                    </div>

                    {{-- <div class="col-md-12"> --}}
                        {{-- <div class="mb-2">
                            <label class="form-label">N° Carte professionnelle</label>
                            <input type="text" class="form-control" name="numero_carte_professionnelle"
                                value="{{ old('numero_carte_professionnelle', Auth::user()->agent->numero_carte_professionnelle) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Expiration carte professionnelle</label>
                            <input type="date" class="form-control" name="expiration_carte_professionnelle"
                                value="{{ old('expiration_carte_professionnelle', Auth::user()->agent->expiration_carte_professionnelle?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Dernière visite médicale</label>
                            <input type="date" class="form-control" name="derniere_visite_medicale"
                                value="{{ old('derniere_visite_medicale', Auth::user()->agent->derniere_visite_medicale?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Prochaine visite médicale</label>
                            <input type="date" class="form-control" name="prochaine_visite_medicale"
                                value="{{ old('prochaine_visite_medicale', Auth::user()->agent->prochaine_visite_medicale?->format('Y-m-d')) }}">
                        </div> --}}
                        {{-- <div class="mb-2">
                            <label class="form-label">Dernière évaluation</label>
                            <input type="date" class="form-control" name="derniere_evaluation"
                                value="{{ old('derniere_evaluation', Auth::user()->agent->derniere_evaluation?->format('Y-m-d')) }}">
                        </div> --}}

                    {{-- </div> --}}


                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Enregistrer</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            </div>
        </form>
    </div>
</div>


{{-- <!-- Modal Modifier Agent -->
<div class="modal fade" id="agentModal11" tabindex="-1" aria-labelledby="editAgentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form action="{{ route('agents.update', $agent->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary" id="editAgentModalLabel">Modifier les informations de
                    l'agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">

                    <!-- Informations Personnelles -->
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2 text-dark">Informations Personnelles</h6>
                        <div class="mb-2">
                            <label class="form-label">ID Agent</label>
                            <input type="text" class="form-control" name="identifiant_agent"
                                value="{{ old('identifiant_agent', Auth::user()->agent->identifiant_agent) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Date de naissance</label>
                            <input type="date" class="form-control" name="date_naissance"
                                value="{{ old('date_naissance', Auth::user()->agent->date_naissance?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Lieu de naissance</label>
                            <input type="text" class="form-control" name="lieu_naissance"
                                value="{{ old('lieu_naissance', Auth::user()->agent->lieu_naissance) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nationalité</label>
                            <select name="nationalite" id="nationalite" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="ivoirienne"
                                    {{ $agent->nationalite == 'ivoirienne' ? 'selected' : '' }}>
                                    Ivoirienne</option>
                                <option value="autres" {{ $agent->nationalite == 'autres' ? 'selected' : '' }}>Autre
                                    nationnalité</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Situation Matrimoniale</label>
                            <select name="situation_familiale" id="situation_familiale" class="form-select">
                                <option value="">-- Sélectionnez --</option>
                                <option value="célibataire"
                                    {{ $agent->situation_matrimoniale == 'célibataire' ? 'selected' : '' }}>Célibataire
                                </option>
                                <option value="marié(e)"
                                    {{ $agent->situation_matrimoniale == 'marié(e)' ? 'selected' : '' }}>Marié(e)
                                </option>
                                <option value="divorcé(e)"
                                    {{ $agent->situation_matrimoniale == 'divorcé(e)' ? 'selected' : '' }}>Divorcé(e)
                                </option>
                                <option value="veuf(ve)"
                                    {{ $agent->situation_matrimoniale == 'veuf(ve)' ? 'selected' : '' }}>Veuf(ve)
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Coordonnées -->
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2 text-dark">Coordonnées</h6>
                        <div class="mb-2">
                            <label class="form-label">Téléphone</label>
                            <input type="text" class="form-control" name="telephone"
                                value="{{ old('telephone', Auth::user()->agent->telephone) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email"
                                value="{{ old('email', Auth::user()->agent->email) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Adresse</label>
                            <input type="text" class="form-control" name="adresse"
                                value="{{ old('adresse', Auth::user()->agent->adresse) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Contact d'urgence - Nom</label>
                            <input type="text" class="form-control" name="contact_urgence_nom"
                                value="{{ old('contact_urgence_nom', Auth::user()->agent->contact_urgence_nom) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Contact d'urgence - Téléphone</label>
                            <input type="text" class="form-control" name="contact_urgence_telephone"
                                value="{{ old('contact_urgence_telephone', Auth::user()->agent->contact_urgence_telephone) }}">
                        </div>
                    </div>

                    <!-- Informations Professionnelles -->
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2 text-dark">Informations Professionnelles</h6>
                        <div class="mb-2">
                            <label class="form-label">Date d'embauche</label>
                            <input type="date" class="form-control" name="date_embauche"
                                value="{{ old('date_embauche', Auth::user()->agent->date_embauche?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Poste</label>
                            <input type="text" class="form-control" name="poste"
                                value="{{ old('poste', Auth::user()->agent->poste) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Direction</label>

                            <select name="direction" id="direction" class="form-select">
                                <option value="">-- Sélectionnez --</option>
                                <option value="DG" {{ $agent->direction == 'DG' ? 'selected' : '' }}>Direction
                                    Générale
                                </option>
                                <option value="DTA" {{ $agent->direction == 'DTA' ? 'selected' : '' }}>Direction
                                    Technique et Actuariat
                                </option>
                                <option value="DDC" {{ $agent->direction == 'DDC' ? 'selected' : '' }}>Direction du
                                    Developpement Commerciale
                                </option>
                                <option value="DSI" {{ $agent->direction == 'DSI' ? 'selected' : '' }}>Direction
                                    des Services D'Informations
                                </option>
                                <option value="DFC" {{ $agent->direction == 'DFC' ? 'selected' : '' }}>Direction
                                    Financière et Comptable
                                </option>
                                <option value="DRH" {{ $agent->direction == 'DSI' ? 'selected' : '' }}>Direction
                                    des Resources Humaines
                                </option>
                                <option value="Autres" {{ $agent->direction == 'autres' ? 'selected' : '' }}>Autre
                                    Direction
                                </option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Service</label>
                            <input type="text" class="form-control" name="service"
                                value="{{ old('service', Auth::user()->agent->service) }}">
                        </div>
                    </div>

                    <!-- Administratif -->
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2 text-dark">Administratif</h6>
                        <div class="mb-2">
                            <label class="form-label">Matricule</label>
                            <input type="text" class="form-control" name="matricule"
                                value="{{ old('matricule', Auth::user()->agent->matricule) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">N° Carte professionnelle</label>
                            <input type="text" class="form-control" name="numero_carte_professionnelle"
                                value="{{ old('numero_carte_professionnelle', Auth::user()->agent->numero_carte_professionnelle) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Expiration carte professionnelle</label>
                            <input type="date" class="form-control" name="expiration_carte_professionnelle"
                                value="{{ old('expiration_carte_professionnelle', Auth::user()->agent->expiration_carte_professionnelle?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Dernière visite médicale</label>
                            <input type="date" class="form-control" name="derniere_visite_medicale"
                                value="{{ old('derniere_visite_medicale', Auth::user()->agent->derniere_visite_medicale?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Prochaine visite médicale</label>
                            <input type="date" class="form-control" name="prochaine_visite_medicale"
                                value="{{ old('prochaine_visite_medicale', Auth::user()->agent->prochaine_visite_medicale?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Dernière évaluation</label>
                            <input type="date" class="form-control" name="derniere_evaluation"
                                value="{{ old('derniere_evaluation', Auth::user()->agent->derniere_evaluation?->format('Y-m-d')) }}">
                        </div>
                    </div>

                </div> <!-- /row -->
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Enregistrer</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            </div>
        </form>
    </div>
</div> --}}

{{-- <div class="modal fade" id="agentModal22" tabindex="-1" aria-labelledby="agentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('agents.update', $agent->id) }}" enctype="multipart/form-data">

            @csrf
            @method('PUT')


            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="agentModalLabel">Modifier les informations de l’agent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="agent_id" value="{{ $agent->id }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control"
                                value="{{ $agent->agent->nom }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="prenoms" class="form-label">Prénoms</label>
                            <input type="text" name="prenoms" id="prenoms" class="form-control"
                                value="{{ $agent->agent->prenom }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ $agent->email }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="text" name="telephone" id="telephone" class="form-control"
                                value="{{ $agent->agent->telephone }}">
                        </div>

                        <div class="col-md-6">
                            <label for="date_naissance" class="form-label">Date de naissance</label>
                            <input type="date" name="date_naissance" id="date_naissance" class="form-control"
                                value="{{ $agent->agent->date_naissance }}">
                        </div>

                        <div class="col-md-6">
                            <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
                            <input type="text" name="lieu_naissance" id="lieu_naissance" class="form-control"
                                value="{{ $agent->agent->lieu_naissance }}">
                        </div>

                        <div class="col-md-6">
                            <label for="sexe" class="form-label">Sexe</label>
                            <select name="sexe" id="sexe" class="form-select">
                                <option value="">-- Sélectionnez --</option>
                                <option value="M" {{ $agent->agent->sexe == 'M' ? 'selected' : '' }}>Masculin
                                </option>
                                <option value="F" {{ $agent->agent->sexe == 'F' ? 'selected' : '' }}>Féminin
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="situation_matrimoniale" class="form-label">Situation matrimoniale</label>
                            <select name="situation_matrimoniale" id="situation_matrimoniale" class="form-select">
                                <option value="">-- Sélectionnez --</option>
                                <option value="célibataire"
                                    {{ $agent->situation_matrimoniale == 'célibataire' ? 'selected' : '' }}>Célibataire
                                </option>
                                <option value="marié(e)"
                                    {{ $agent->situation_matrimoniale == 'marié(e)' ? 'selected' : '' }}>Marié(e)
                                </option>
                                <option value="divorcé(e)"
                                    {{ $agent->situation_matrimoniale == 'divorcé(e)' ? 'selected' : '' }}>Divorcé(e)
                                </option>
                                <option value="veuf(ve)"
                                    {{ $agent->situation_matrimoniale == 'veuf(ve)' ? 'selected' : '' }}>Veuf(ve)
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="adresse" class="form-label">Adresse</label>
                            <input type="text" name="adresse" id="adresse" class="form-control"
                                value="{{ $agent->adresse }}">
                        </div>

                        <div class="col-md-6">
                            <label for="nationnalite" class="form-label">Nationnalité</label>
                            <select name="nationnalite" id="nationnalite" class="form-select" required>
                                <option value="">-- Sélectionnez --</option>
                                <option value="ivoirienne" {{ $agent->ivoirienne == 'ivoirienne' ? 'selected' : '' }}>
                                    Ivoirienne</option>
                                <option value="autres" {{ $agent->ivoirienne == 'autres' ? 'selected' : '' }}>Autre
                                    nationnalité</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label for="photo" class="form-label">Photo (optionnel)</label>
                            <input type="file" name="photo" id="photo" class="form-control">
                            @if ($agent->photo)
                                <small class="text-muted d-block mt-1">Photo actuelle : <a
                                        href="{{ asset('storage/' . $agent->photo) }}"
                                        target="_blank">Voir</a></small>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <div class="row g-3">
                        <fieldset class="row mb-3">
                            <legend class="col-form-label col-sm-2 pt-0">Informations Professionnelles</legend>

                            <div class="col-md-6">
                                <label for="adresse" class="form-label">Adresse</label>
                                <input type="text" name="adresse" id="adresse" class="form-control"
                                    value="{{ $agent->adresse }}">
                            </div>
                            <div class="col-md-6">
                                <label for="adresse" class="form-label">Adresse</label>
                                <input type="text" name="adresse" id="adresse" class="form-control"
                                    value="{{ $agent->adresse }}">
                            </div>

                        </fieldset>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </div>
        </form>
    </div>
</div> --}}
