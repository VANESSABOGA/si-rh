<div class="modal fade" id="agentModalCreate" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Styles scopés pour la modale RH -->
            <style>
                #agentModalCreate .modal-header-rh {
                    background: #033f1f;
                    border-bottom: 3px solid #F9B233;
                }

                #agentModalCreate .section-header-rh {
                    color: #033f1f;
                    font-weight: 700;
                    font-size: 0.85rem;
                    letter-spacing: 0.05em;
                    text-transform: uppercase;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding-bottom: 0.4rem;
                    border-bottom: 2px solid #e2e8f0;
                    margin-top: 1.5rem;
                    margin-bottom: 1rem;
                }

                #agentModalCreate .section-header-rh i {
                    color: #F9B233;
                    font-size: 1.2rem;
                }

                #agentModalCreate .form-control:focus,
                #agentModalCreate .form-select:focus {
                    border-color: #033f1f;
                    box-shadow: 0 0 0 0.25rem rgba(3, 63, 31, 0.15);
                }

                #agentModalCreate .alert-info-rh {
                    background-color: rgba(3, 63, 31, 0.05);
                    border: 1px solid rgba(3, 63, 31, 0.15);
                    color: #033f1f;
                }

                #agentModalCreate .btn-submit-rh {
                    background-color: #033f1f;
                    color: #ffffff;
                    border: none;
                    font-weight: 600;
                    transition: all 0.2s ease;
                }

                #agentModalCreate .btn-submit-rh:hover {
                    background-color: #022914;
                    color: #ffffff;
                    box-shadow: 0 4px 12px rgba(3, 63, 31, 0.25);
                }

                #agentModalCreate .btn-cancel-rh {
                    background-color: #f1f5f9;
                    color: #475569;
                    border: 1px solid #cbd5e1;
                    font-weight: 600;
                }

                #agentModalCreate .btn-cancel-rh:hover {
                    background-color: #e2e8f0;
                    color: #1e293b;
                }
            </style>

            <form action="{{ route('admins.agents.store') }}" method="POST">

                @csrf

                {{-- ============================================================
                    HEADER
                ============================================================= --}}
                <div class="modal-header modal-header-rh text-white px-4 py-3">

                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center p-2"
                            style="background: rgba(249, 178, 51, 0.2); border: 1px solid #F9B233;">
                            <i class="bx bx-user-plus fs-4" style="color: #F9B233;"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0">Créer un nouvel agent</h5>
                            <small class="text-white-50">Saisie des informations d'embauche et d'affectation</small>
                        </div>
                    </div>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Fermer"></button>

                </div>


                {{-- ============================================================
                    BODY
                ============================================================= --}}
                <div class="modal-body p-4">

                    <div class="alert alert-info-rh rounded-3 p-3 d-flex align-items-start gap-3 mb-3">
                        <i class="bx bx-info-circle fs-4 flex-shrink-0 mt-1" style="color: #033f1f;"></i>
                        <div class="fs-7">
                            <strong>Note d'information :</strong> Un compte d'accès utilisateur sera automatiquement
                            associé à cette adresse e-mail. L'agent pourra ensuite compléter son profil (contact,
                            urgence, informations personnelles) directement depuis son espace.
                        </div>
                    </div>


                    {{-- IDENTITE MINIMALE --}}
                    <div class="section-header-rh">
                        <i class="bx bx-id-card"></i>
                        <span>Identité de l'agent</span>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Nom <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control form-control-md"
                                placeholder="Ex: KOUASSI" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Prénom <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="prenom" class="form-control form-control-md"
                                placeholder="Ex: Jean-Paul" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold fs-7 text-dark">Matricule <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="matricule" class="form-control form-control-md"
                                placeholder="Ex: AGT-00123" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Email professionnel (Connexion) <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bx bx-envelope"></i></span>
                                <input type="email" name="email" class="form-control form-control-md"
                                    placeholder="exemple@entreprise.com" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold fs-7 text-dark">Telephone <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bx bx-phone"></i></span>
                                <input type="tel" name="telephone" class="form-control form-control-md" minlength="10" maxlength="10"
                                    placeholder="00 00 00 00 00" required>
                            </div>
                        </div>

                    </div>


                    {{-- AFFECTATION --}}
                    <div class="section-header-rh">
                        <i class="bx bx-buildings"></i>
                        <span>Affectation hiérarchique</span>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Direction <span
                                    class="text-danger">*</span></label>
                            <select name="direction_id" class="form-select form-select-md" required>
                                <option value="" selected disabled>-- Sélectionner --</option>
                                @foreach ($directionsListe as $d)
                                    <option value="{{ $d->id }}">
                                        {{ $d->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Département <span
                                    class="text-danger">*</span></label>
                            <select name="departement_id" class="form-select form-select-md" required>
                                <option value="" selected disabled>-- Sélectionner --</option>
                                @foreach ($departementsListe as $dep)
                                    <option value="{{ $dep->id }}">
                                        {{ $dep->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Service</label>
                            <select name="service_id" class="form-select form-select-md">
                                <option value="" selected disabled>-- Sélectionner --</option>
                                @foreach ($servicesListe as $s)
                                    <option value="{{ $s->id }}">
                                        {{ $s->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Poste occupé <span
                                    class="text-danger">*</span></label>
                            <select name="poste_id" class="form-select form-select-md" required>
                                <option value="" selected disabled>-- Sélectionner --</option>
                                @foreach ($postesListe as $p)
                                    <option value="{{ $p->id }}">
                                        {{ $p->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Supérieur hiérarchique</label>
                            <select name="superieur_id" class="form-select form-select-md">
                                <option value="" selected disabled>-- Aucun --</option>
                                @foreach ($superieursListe as $sup)
                                    <option value="{{ $sup->id }}">
                                        {{ $sup->nom }} {{ $sup->prenom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Date d'embauche <span
                                    class="text-danger">*</span></label>
                            <input type="date" name="date_embauche" class="form-control form-control-md" required>
                        </div>

                    </div>


                    {{-- CONTRAT --}}
                    <div class="section-header-rh">
                        <i class="bx bx-file"></i>
                        <span>Conditions de contrat</span>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Type de contrat <span
                                    class="text-danger">*</span></label>
                            <select name="type_contrat" class="form-select form-select-md" required>
                                <option value="" selected disabled>-- Sélectionner --</option>
                                @foreach (['cdi', 'cdd', 'stage', 'consultant', 'prestataire'] as $type)
                                    <option value="{{ $type }}">
                                        {{ strtoupper($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Référence du contrat</label>
                            <input type="text" name="contrat_reference" class="form-control form-control-md"
                                placeholder="Ex: CT-2026-045">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Date de fin de contrat</label>
                            <input type="date" name="contrat_date_fin" class="form-control form-control-md">
                            <div class="form-text fs-8 text-muted">A laisser vide s'il s'agit d'un contrat à durée
                                indéterminée (CDI).</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 text-dark">Salaire de base</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="salaire_base"
                                    class="form-control form-control-md" placeholder="0.00">
                                <span class="input-group-text bg-light text-muted fw-bold">FCFA</span>
                            </div>
                        </div>

                    </div>

                    {{-- ================================== RÔLE DANS LE SI-RH ================================= --}}
                    {{-- <div class="section-header-rh">
                        <i class="bx bx-shield-quarter"></i>
                        <span>Accès & Rôle dans le SI-RH</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold fs-7 text-dark">
                                Rôle attribué <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">
                                    <i class="bx bx-user-check fs-5"></i>
                                </span>
                                <select name="role" class="form-select form-select-md" required>
                                    <option value="" disabled>
                                        -- Sélectionner un rôle --
                                    </option>

                                    <option value="agent" selected>
                                        Agent (Par défaut)
                                    </option>

                                    <option value="n+1">
                                        Responsable (N+1)
                                    </option>

                                    <option value="manager">
                                        Directeur
                                    </option>

                                    <option value="rh">
                                        Gestionnaire RH
                                    </option>

                                    <option value="admin">
                                        Administrateur Système
                                    </option>
                                </select>
                            </div>

                            <div
                                class="alert alert-light border rounded-3 p-2 mt-2 mb-0 d-flex align-items-start gap-2">
                                <i class="bx bx-info-circle text-primary fs-5 flex-shrink-0 mt-1"></i>
                                <span class="fs-8 text-muted">
                                    Par défaut, l'utilisateur recevra le rôle <strong>Agent</strong>. Ce rôle détermine
                                    ses droits d'accès et ses permissions d'action au sein du système.
                                </span>
                            </div>
                        </div>
                    </div> --}}

                </div>


                {{-- ============================================================
                    FOOTER
                ============================================================= --}}
                <div class="modal-footer bg-light px-4 py-3 border-top">

                    <button type="button" class="btn btn-cancel-rh px-4 py-2 rounded-3" data-bs-dismiss="modal">
                        <i class="bx bx-x me-1"></i> Annuler
                    </button>

                    <button type="submit" class="btn btn-submit-rh px-4 py-2 rounded-3">
                        <i class="bx bx-save me-1"></i> Enregistrer l'agent
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
    // jQuery est chargé en fin de page : on attend le chargement complet du document.
    document.addEventListener('DOMContentLoaded', function() {
        // Fonction pour gérer l'état du champ selon le type de contrat
        function handleContratDateFin() {
            var selectedValue = $('select[name="type_contrat"]').val();

            if (selectedValue === 'cdi') {
                // Vider la valeur, griser et bloquer la saisie
                $('input[name="contrat_date_fin"]')
                    .val('')
                    .prop('readonly', true)
                    .css('background-color', '#e9ecef');
            } else {
                // Réactiver le champ pour les autres contrats (CDD, Stage, etc.)
                $('input[name="contrat_date_fin"]')
                    .prop('readonly', false)
                    .css('background-color', '#ffffff');
            }
        }

        // Exécuter au changement de la liste déroulante
        $('select[name="type_contrat"]').on('change', handleContratDateFin);

        // Exécuter au chargement initial
        handleContratDateFin();
    });
</script>