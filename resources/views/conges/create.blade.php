@extends('layouts.main')

@section('content')

    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-light: rgba(249, 178, 51, 0.12);
            --rh-danger: #dc3545;
            --rh-success: #198754;
            --rh-info: #0d6efd;
            --rh-warning: #f59e0b;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }
        .ci-page-title { color: var(--rh-primary); font-weight: 700; }

        .ci-hero {
            border-radius: var(--rh-radius);
            padding: 1.5rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
        }
        .ci-hero h1 { color: #fff; font-size: 1.25rem; font-weight: 700; margin: 0 0 .35rem; }
        .ci-hero p  { margin: 0; color: rgba(255, 255, 255, .82); font-size: .85rem; }

        .ci-card {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04); margin-bottom: 1.25rem;
        }
        .ci-card-header {
            background: linear-gradient(90deg, #f8fafc 0%, #fff 100%);
            border-bottom: 1px solid var(--rh-border);
            padding: .95rem 1.35rem;
        }
        .ci-card-header h6 {
            color: var(--rh-primary); font-weight: 700;
            text-transform: uppercase; font-size: .78rem;
            letter-spacing: .06em; display: flex; align-items: center; margin: 0;
        }
        .ci-card-header h6 i { color: var(--rh-gold); font-size: 1.2rem; margin-right: .55rem; }
        .ci-card-body { padding: 1.5rem; }

        .ci-label {
            display: block; font-size: .8rem; font-weight: 600;
            color: #334155; margin-bottom: .4rem; line-height: 1.4;
        }
        .ci-label .required { color: var(--rh-danger); font-weight: 700; margin-left: .1rem; }

        .form-control, .form-select {
            font-size: .88rem; border: 1px solid var(--rh-border);
            border-radius: 10px; padding: .65rem .9rem;
            transition: border-color .2s ease, box-shadow .2s ease;
            min-height: 44px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
        }
        textarea.form-control { min-height: 100px; resize: vertical; line-height: 1.6; }

        .form-text {
            font-size: .72rem; color: var(--rh-muted);
            margin-top: .35rem; display: flex; align-items: flex-start; gap: .3rem;
        }
        .form-text i { margin-top: .15rem; flex-shrink: 0; }

        /* Info box */
        .ci-info-box {
            background: linear-gradient(135deg, var(--rh-primary-light) 0%, #fff 100%);
            border-left: 4px solid var(--rh-primary);
            border-radius: 10px; padding: 1rem 1.25rem;
            font-size: .85rem; color: #334155; line-height: 1.6;
        }
        .ci-info-box strong { color: var(--rh-primary); }
        .ci-info-box ul { margin: .5rem 0 0 1rem; padding: 0; }
        .ci-info-box li { margin-bottom: .2rem; }

        /* Solde preview */
        .ci-solde-preview {
            background: #f8fafc;
            border: 2px dashed var(--rh-border);
            border-radius: 12px;
            padding: 1.15rem 1.35rem;
            margin-top: .75rem;
            display: none;
        }
        .ci-solde-preview.visible { display: block; }

        .ci-solde-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: .45rem 0; border-bottom: 1px dashed #e2e8f0;
        }
        .ci-solde-row:last-child { border-bottom: none; }
        .ci-solde-label { font-size: .82rem; color: var(--rh-muted); font-weight: 600; }
        .ci-solde-value { font-size: .92rem; font-weight: 800; color: var(--rh-primary); }

        .ci-depassement-alert {
            background: rgba(220, 53, 69, .08);
            border: 1px solid rgba(220, 53, 69, .25);
            border-radius: 10px;
            padding: .85rem 1rem;
            margin-top: .5rem;
            color: var(--rh-danger);
            font-size: .82rem;
            display: none;
        }
        .ci-depassement-alert.visible { display: block; }
        .ci-depassement-alert strong { font-weight: 800; }

        /* Boutons */
        .ci-btn-primary {
            background: var(--rh-primary); color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 700; padding: .8rem 1.75rem;
            border-radius: 10px; transition: all .2s ease;
            font-size: .9rem;
        }
        .ci-btn-primary:hover { background: var(--rh-primary-dark); color: #fff; transform: translateY(-1px); }

        .ci-btn-outline {
            background: #fff; color: var(--rh-muted);
            border: 1px solid var(--rh-border);
            font-weight: 500; padding: .8rem 1.25rem;
            border-radius: 10px; transition: all .2s ease;
            text-decoration: none; font-size: .9rem;
            display: inline-flex; align-items: center; gap: .35rem;
        }
        .ci-btn-outline:hover { background: #f8fafc; color: #334155; border-color: #94a3b8; }

        @media (max-width: 768px) {
            .ci-hero { padding: 1.25rem 1.35rem; }
            .ci-hero h1 { font-size: 1.05rem; }
            .ci-card-body { padding: 1.15rem; }
        }
    </style>

    @php
        $soldeParType = [];
        foreach ($types as $t) {
            $solde = \App\Models\SoldeConge::where([
                'agent_id'      => $agent->id,
                'type_conge_id' => $t->id,
                'annee'         => now()->year,
            ])->first();
            $soldeParType[$t->id] = [
                'gere'    => !is_null($t->nb_jours_par_an),
                'restant' => $solde?->solde_restant ?? $t->nb_jours_par_an,
            ];
        }
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 ci-page-title">CONGÉS</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('conges.index') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                Mes congés
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Nouvelle demande
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="ci-hero mb-4">
            <h1 class="d-flex align-items-center gap-2">
                <i class="bx bx-calendar-plus" style="color: var(--rh-gold);"></i>
                Nouvelle demande de congé
            </h1>
            <p>Remplissez le formulaire ci-dessous pour soumettre votre demande.</p>
        </div>

        {{-- ERREURS GLOBALES --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-4 border-0 rounded-3">
                <strong><i class="bx bx-error-circle me-1"></i> Erreurs de saisie :</strong>
                <ul class="mb-0 mt-2" style="padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('conges.store') }}" method="POST" enctype="multipart/form-data" id="formConge">
            @csrf

            {{-- INFOS AGENT --}}
            <div class="ci-card">
                <div class="ci-card-header">
                    <h6><i class="bx bx-user-circle"></i> Informations du demandeur</h6>
                </div>
                <div class="ci-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="ci-label">Nom et Prénoms</label>
                            <input type="text" class="form-control" value="{{ $agent->nom }} {{ $agent->prenom }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="ci-label">Matricule</label>
                            <input type="text" class="form-control font-monospace" value="{{ $agent->matricule }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="ci-label">Direction</label>
                            <input type="text" class="form-control"
                                   value="{{ $agent->affectationActuelle?->direction?->libelle ?? '—' }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DÉTAIL DEMANDE --}}
            <div class="ci-card">
                <div class="ci-card-header">
                    <h6><i class="bx bx-calendar"></i> Détail de la demande</h6>
                </div>
                <div class="ci-card-body">

                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label for="type_conge_id" class="ci-label">
                                <span class="required">*</span> Type de congé
                            </label>
                            <select name="type_conge_id" id="type_conge_id"
                                    class="form-select @error('type_conge_id') is-invalid @enderror" required>
                                <option value="">— Sélectionner un type —</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}"
                                            data-solde="{{ $t->nb_jours_par_an }}"
                                            data-restant="{{ $soldeParType[$t->id]['restant'] ?? '' }}"
                                            data-gere="{{ $soldeParType[$t->id]['gere'] ? '1' : '0' }}"
                                            @selected(old('type_conge_id') == $t->id)>
                                        {{ $t->libelle }}
                                        @if ($t->nb_jours_par_an)
                                            ({{ $t->nb_jours_par_an }} j/an)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('type_conge_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date_debut" class="ci-label">
                                <span class="required">*</span> Date de début
                            </label>
                            <input type="date" name="date_debut" id="date_debut"
                                   class="form-control @error('date_debut') is-invalid @enderror"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('date_debut') }}" required>
                            @error('date_debut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date_fin" class="ci-label">
                                <span class="required">*</span> Date de fin
                            </label>
                            <input type="date" name="date_fin" id="date_fin"
                                   class="form-control @error('date_fin') is-invalid @enderror"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('date_fin') }}" required>
                            @error('date_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- APERÇU SOLDE --}}
                    <div class="ci-solde-preview" id="soldePreview">
                        <div class="ci-solde-row">
                            <span class="ci-solde-label">Solde disponible pour ce type</span>
                            <span class="ci-solde-value" id="soldeDispo">—</span>
                        </div>
                        <div class="ci-solde-row">
                            <span class="ci-solde-label">Nombre de jours demandés</span>
                            <span class="ci-solde-value" id="soldeDemande">—</span>
                        </div>
                        <div class="ci-solde-row">
                            <span class="ci-solde-label">Solde après validation</span>
                            <span class="ci-solde-value" id="soldeApres">—</span>
                        </div>
                    </div>

                    <div class="ci-depassement-alert" id="depassementAlert">
                        <strong><i class="bx bx-error-circle me-1"></i> Attention :</strong>
                        Le nombre de jours demandés dépasse votre solde disponible.
                        Votre demande sera <strong>marquée comme dépassement</strong> et devra être validée
                        par votre N+1 <strong>et</strong> les RH.
                    </div>

                </div>
            </div>

            {{-- MOTIF + PIÈCE JOINTE --}}
            <div class="ci-card">
                <div class="ci-card-header">
                    <h6><i class="bx bx-detail"></i> Motif et justificatif</h6>
                </div>
                <div class="ci-card-body">
                    <div class="mb-3">
                        <label for="motif" class="ci-label">Motif <span class="text-muted">(optionnel)</span></label>
                        <textarea name="motif" id="motif" rows="3" maxlength="1000"
                                  class="form-control @error('motif') is-invalid @enderror"
                                  placeholder="Précisez si nécessaire...">{{ old('motif') }}</textarea>
                        @error('motif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="piece_jointe" class="ci-label">
                            Justificatif <span class="text-muted">(si requis par le type de congé)</span>
                        </label>
                        <input type="file" name="piece_jointe" id="piece_jointe"
                               class="form-control @error('piece_jointe') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text">
                            <i class="bx bx-info-circle"></i>
                            Formats acceptés : PDF, JPG, PNG. Taille max : 5 Mo.
                        </div>
                        @error('piece_jointe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- INFOS WORKFLOW --}}
            <div class="ci-card">
                <div class="ci-card-body">
                    <div class="ci-info-box">
                        <strong><i class="bx bx-info-circle"></i> Circuit de validation</strong>
                        <ul>
                            <li>Votre demande sera d'abord transmise à <strong>votre N+1</strong> pour validation.</li>
                            <li>Après validation N+1, elle sera transmise aux <strong>RH</strong> pour validation finale.</li>
                            <li>Vous serez notifié par email à chaque étape.</li>
                            <li>Vous pouvez annuler votre demande tant qu'elle n'a pas été validée par les RH.</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mb-5">
                <a href="{{ route('conges.index') }}" class="ci-btn-outline">
                    <i class="bx bx-arrow-back"></i> Annuler
                </a>
                <button type="submit" class="ci-btn-primary">
                    <i class="bx bx-send"></i> Soumettre ma demande
                </button>
            </div>

        </form>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const selectType   = document.getElementById('type_conge_id');
        const dateDebut    = document.getElementById('date_debut');
        const dateFin      = document.getElementById('date_fin');
        const soldePreview = document.getElementById('soldePreview');
        const soldeDispo   = document.getElementById('soldeDispo');
        const soldeDemande = document.getElementById('soldeDemande');
        const soldeApres   = document.getElementById('soldeApres');
        const alertDep     = document.getElementById('depassementAlert');

        // Jours fériés (à charger depuis un endpoint ou inline — ici exemple)
        const feries = @json(\App\Models\JoursFeries::whereYear('date', date('Y'))->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->toDateString()));

        function calculerJoursOuvrables(debut, fin) {
            if (!debut || !fin) return 0;
            const d1 = new Date(debut);
            const d2 = new Date(fin);
            if (d1 > d2) return 0;

            let count = 0;
            const current = new Date(d1);
            while (current <= d2) {
                const day = current.getDay(); // 0 = dimanche
                const iso = current.toISOString().slice(0, 10);
                if (day !== 0 && !feries.includes(iso)) {
                    count++;
                }
                current.setDate(current.getDate() + 1);
            }
            return count;
        }

        function majApercu() {
            const opt   = selectType.options[selectType.selectedIndex];
            const gere  = opt?.dataset.gere === '1';
            const rest  = parseFloat(opt?.dataset.restant || 0);

            const nbJours = calculerJoursOuvrables(dateDebut.value, dateFin.value);

            if (!selectType.value || nbJours === 0) {
                soldePreview.classList.remove('visible');
                alertDep.classList.remove('visible');
                return;
            }

            if (gere) {
                soldePreview.classList.add('visible');
                soldeDispo.textContent = rest.toFixed(1) + ' jour(s)';
                soldeDemande.textContent = nbJours.toFixed(1) + ' jour(s)';

                const apres = rest - nbJours;
                soldeApres.textContent = apres.toFixed(1) + ' jour(s)';
                soldeApres.style.color = apres < 0 ? 'var(--rh-danger)' : 'var(--rh-success)';

                if (apres < 0) {
                    alertDep.classList.add('visible');
                } else {
                    alertDep.classList.remove('visible');
                }
            } else {
                soldePreview.classList.remove('visible');
                alertDep.classList.remove('visible');
            }
        }

        selectType.addEventListener('change', majApercu);
        dateDebut.addEventListener('change', majApercu);
        dateFin.addEventListener('change', majApercu);

        // Contrainte date_fin >= date_debut
        dateDebut.addEventListener('change', function() {
            dateFin.min = this.value;
            if (dateFin.value && dateFin.value < this.value) {
                dateFin.value = this.value;
            }
        });

        majApercu();
    });
    </script>

@endsection
