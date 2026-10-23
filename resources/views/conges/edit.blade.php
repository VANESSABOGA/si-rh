@extends('layouts.main')

@section('content')

    <style>
        {{-- ⚠️ Copie EXACTEMENT le même <style> que create.blade.php --}}
    </style>

    @php
        $soldeParType = [];
        foreach ($types as $t) {
            $solde = \App\Models\SoldeConge::where([
                'agent_id'      => $agent->id,
                'type_conge_id' => $t->id,
                'annee'         => $demande->date_debut->year,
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
                        <li class="breadcrumb-item">
                            <a href="{{ route('conges.show', $demande) }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                {{ $demande->reference }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Modifier
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="ci-hero mb-4">
            <h1 class="d-flex align-items-center gap-2">
                <i class="bx bx-edit" style="color: var(--rh-gold);"></i>
                Modifier la demande {{ $demande->reference }}
            </h1>
            <p>Vous pouvez modifier votre demande tant qu'elle est en attente de validation par votre N+1.</p>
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

        <form action="{{ route('conges.update', $demande) }}" method="POST" enctype="multipart/form-data" id="formConge">
            @csrf
            @method('PUT')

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
                                            @selected(old('type_conge_id', $demande->type_conge_id) == $t->id)>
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
                                   value="{{ old('date_debut', $demande->date_debut?->format('Y-m-d')) }}" required>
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
                                   value="{{ old('date_fin', $demande->date_fin?->format('Y-m-d')) }}" required>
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
                                  placeholder="Précisez si nécessaire...">{{ old('motif', $demande->motif) }}</textarea>
                        @error('motif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($demande->piece_jointe)
                        <div class="alert alert-info mb-3 py-2" style="font-size:.82rem;">
                            <i class="bx bx-file me-1"></i>
                            Justificatif actuel :
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($demande->piece_jointe) }}"
                               target="_blank" class="fw-bold">
                                Voir le fichier
                            </a>
                        </div>
                    @endif

                    <div class="mb-2">
                        <label for="piece_jointe" class="ci-label">
                            Remplacer le justificatif <span class="text-muted">(optionnel)</span>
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

            {{-- ACTIONS --}}
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mb-5">
                <a href="{{ route('conges.show', $demande) }}" class="ci-btn-outline">
                    <i class="bx bx-arrow-back"></i> Annuler
                </a>
                <button type="submit" class="ci-btn-primary">
                    <i class="bx bx-save"></i> Enregistrer les modifications
                </button>
            </div>

        </form>

    </div>

    <script>
        {{-- ⚠️ Copie EXACTEMENT le même <script> que create.blade.php --}}
    </script>

@endsection
