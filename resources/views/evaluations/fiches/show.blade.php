@extends('layouts.main')

@section('content')
@include('evaluations.partials.styles')
@php
    use App\Models\Evaluation\Fiche;
    $campagne = $fiche->campagne;
    $exercice = $campagne->exercice;
    $badge = [Fiche::OBJ_BROUILLON => 'ev-or', Fiche::OBJ_SOUMIS => 'ev-neutre', Fiche::OBJ_VALIDES => 'ev-ok'];
    $min = $controle['min']; $max = $controle['max'];
    $moi = $droits['collaborateur'];
    $phaseEval = ! in_array($fiche->statut, [Fiche::OBJ_BROUILLON, Fiche::OBJ_SOUMIS, Fiche::OBJ_VALIDES], true);
    $retard = $phaseEval
        ? $campagne->date_cloture_eval->endOfDay()->isPast() && $fiche->statut !== Fiche::EVAL_N1_SOUMISE
        : $campagne->date_cloture_objectifs->endOfDay()->isPast() && $fiche->statut !== Fiche::OBJ_VALIDES;
    $saisieEval = $droits['autoevaluer'] || $droits['evaluer'];
    $champNote = $droits['evaluer'] ? 'note_n1' : 'note_auto';
    $nbNotes = $fiche->objectifs->filter(fn ($o) => $o->evaluation && $o->evaluation->{$champNote} !== null)->count();
    $libNote = fn ($n) => $n === null ? null : $n . ' — ' . ($bareme[$n]['libelle'] ?? '') . ' (' . \App\Services\Evaluation\ReferentielService::nombre($bareme[$n]['points'] ?? 0) . ' pts)';
    $champs = ['statut' => 'Statut', 'evaluateur' => 'Évaluateur (N+1)', 'creation' => 'Objectif ajouté', 'modification' => 'Objectif modifié', 'suppression' => 'Objectif supprimé',
        'note_auto' => 'Note d\'autoévaluation', 'commentaire_auto' => 'Commentaire d\'autoévaluation', 'note_n1' => 'Note N+1', 'commentaire_n1' => 'Commentaire N+1',
        'piece_jointe' => 'Reporting DAICIC joint', 'plan_developpement' => 'Plan de développement'];
    $valeur = fn ($v) => Fiche::LIBELLES_STATUT[$v] ?? $v;
    $smart = [
        ['S', 'Spécifique', "Décrit exactement quoi faire, sur quel périmètre et pour quel résultat, sans place à l'interprétation.", 'Champ « Objectif SMART »'],
        ['M', 'Mesurable', "Repose sur un indicateur chiffré (KPI) ou un critère observable pour juger objectivement de l'atteinte.", 'Champs « Indicateur » et « Cible »'],
        ['A', 'Atteignable', 'Ambitieux mais réaliste au regard des moyens, des compétences et du contexte.', 'Validation par le N+1'],
        ['R', 'Pertinent', 'Contribue directement à la stratégie de Yako Africa : il est rattaché à un objectif stratégique.', 'Champ « Rattachement stratégique »'],
        ['T', 'Temporellement défini', 'Comporte une échéance claire. Sans date, pas d\'engagement.', 'Champ « Échéance »'],
    ];
@endphp
<style>
    .ev-sd { border-top: 1px solid var(--ev-border); padding: 14px 18px; }
    .ev-sd:first-of-type { border-top: 0; }
    .ev-obj { border: 1px solid var(--ev-border); border-radius: 10px; padding: 10px 12px; margin-top: 8px; background: #fcfdfc; }
    .ev-obj.ev-impose { background: rgba(249,178,51,.07); border-color: rgba(249,178,51,.45); }
    .ev-obj-libelle { font-weight: 600; color: #1f2937; font-size: 13.5px; }
    .ev-obj-meta { font-size: 12px; color: var(--ev-muted); display: flex; flex-wrap: wrap; gap: 4px 14px; margin-top: 4px; }
    .ev-obj-meta b { color: #334155; font-weight: 600; }
    .ev-vide { font-size: 12.5px; color: var(--ev-muted); border: 1px dashed #cfd8d3; border-radius: 10px; padding: 10px 12px; margin-top: 8px; }
    .ev-infos div { font-size: 13px; }
    .ev-infos .ev-note { margin-bottom: 1px; }
    .ev-actions { position: sticky; bottom: 0; z-index: 5; background: #fff; border: 1px solid var(--ev-border); border-radius: 14px; padding: 12px 16px; box-shadow: 0 -6px 18px rgba(0,0,0,.05); }
    .ev-journal li { font-size: 12.5px; padding: 6px 0; border-bottom: 1px solid #f1f4f2; }
    .ev-eval { margin-top: 10px; padding-top: 10px; border-top: 1px dashed #dfe6e2; }
    .ev-eval-titre { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; color: var(--ev-muted); margin-bottom: 4px; }
    .ev-eval-note { font-weight: 700; color: var(--ev-green); font-size: 13px; }
    .ev-eval-com { font-size: 12.5px; color: #334155; white-space: pre-line; }
</style>

<div class="page-content">
    <div class="ev-entete d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4>{{ $moi ? 'Mes objectifs' : 'Objectifs de ' . $fiche->nom_complet }} {{ $exercice }}</h4>
            <p>{{ $campagne->libelle }} · {{ $phaseEval ? 'évaluation jusqu\'au ' . $campagne->date_cloture_eval->format('d/m/Y') : 'fixation des objectifs jusqu\'au ' . $campagne->date_cloture_objectifs->format('d/m/Y') }}</p>
        </div>
        <span class="ev-badge {{ $badge[$fiche->statut] ?? 'ev-neutre' }}" style="font-size: 13px;">{{ $fiche->libelle_statut }}</span>
    </div>

    @include('evaluations.partials.messages')

    @if ($fiche->statut === Fiche::OBJ_BROUILLON && $fiche->commentaire_renvoi)
        <div class="alert alert-warning d-flex gap-2">
            <i class="bx bx-undo fs-5"></i>
            <div><strong>Fiche renvoyée le {{ $fiche->renvoyee_le?->format('d/m/Y') }}.</strong> Commentaire : {{ $fiche->commentaire_renvoi }}</div>
        </div>
    @endif
    @if ($fiche->statut === Fiche::OBJ_SOUMIS && $moi)
        <div class="alert alert-info d-flex gap-2"><i class="bx bx-time-five fs-5"></i><div>Vos objectifs ont été soumis le {{ $fiche->soumise_le?->format('d/m/Y') }}. Votre N+1 doit maintenant les valider ou vous les renvoyer.</div></div>
    @endif
    @if ($fiche->statut === Fiche::OBJ_VALIDES)
        <div class="alert alert-success d-flex gap-2"><i class="bx bx-lock-alt fs-5"></i><div>Objectifs validés le {{ $fiche->date_fixation?->format('d/m/Y') }}{{ $fiche->valideePar ? ' par ' . $fiche->valideePar->name : '' }}. Ils sont verrouillés jusqu'à l'évaluation de fin d'année.</div></div>
    @endif
    @if ($fiche->statut === Fiche::AUTOEVAL_EN_COURS)
        <div class="alert alert-info d-flex gap-2"><i class="bx bx-edit fs-5"></i><div>
            @if ($moi)
                <strong>Votre autoévaluation est ouverte.</strong> Donnez à chaque objectif une note de 1 à 4 et un commentaire (obligatoire), puis soumettez-la à votre N+1. Elle sert de base à l'entretien : elle n'entre pas dans le calcul du score.
            @else
                Autoévaluation en cours par {{ $fiche->nom_complet }}. Vous pourrez évaluer une fois qu'elle sera soumise.
            @endif
        </div></div>
    @elseif ($fiche->statut === Fiche::AUTOEVAL_SOUMISE)
        <div class="alert alert-info d-flex gap-2"><i class="bx bx-time-five fs-5"></i><div>
            @if ($moi)
                Autoévaluation soumise le {{ $fiche->autoeval_soumise_le?->format('d/m/Y') }}. Votre N+1 réalise maintenant votre évaluation ; ses notes vous seront communiquées lors de la restitution.
            @else
                Autoévaluation soumise le {{ $fiche->autoeval_soumise_le?->format('d/m/Y') }}. Notez chaque objectif de 1 à 4 avec un commentaire (obligatoire) et complétez le plan de développement.
            @endif
        </div></div>
    @elseif ($fiche->statut === Fiche::EVAL_N1_SOUMISE)
        <div class="alert alert-success d-flex gap-2"><i class="bx bx-check-double fs-5"></i><div>
            Évaluation N+1 soumise le {{ $fiche->eval_n1_soumise_le?->format('d/m/Y') }}{{ $fiche->evalN1Par ? ' par ' . $fiche->evalN1Par->name : '' }}. La fiche passe au contrôle des RH puis en comité de calibration.
            @if ($moi) Les notes vous seront communiquées lors de l'entretien de restitution. @endif
        </div></div>
    @endif
    @if ($retard)
        <div class="alert alert-danger d-flex gap-2"><i class="bx bx-alarm-exclamation fs-5"></i><div>La date limite {{ $phaseEval ? 'de l\'évaluation (' . $campagne->date_cloture_eval->format('d/m/Y') . ')' : 'de fixation des objectifs (' . $campagne->date_cloture_objectifs->format('d/m/Y') . ')' }} est dépassée.</div></div>
    @endif

    {{-- Identité figée de la fiche --}}
    <div class="ev-carte">
        <div class="ev-corps">
            <div class="row g-3 ev-infos">
                <div class="col-6 col-lg-2"><div class="ev-note">Collaborateur</div><div class="fw-semibold">{{ $fiche->nom_complet }}</div></div>
                <div class="col-6 col-lg-2"><div class="ev-note">Matricule</div><div>{{ $fiche->matricule ?? '—' }}</div></div>
                <div class="col-6 col-lg-2"><div class="ev-note">Poste</div><div>{{ $fiche->poste ?? '—' }}</div></div>
                <div class="col-6 col-lg-2"><div class="ev-note">Direction</div><div>{{ $fiche->direction ?? '—' }}</div></div>
                <div class="col-6 col-lg-2"><div class="ev-note">Catégorie</div><div>{{ $fiche->categorie_libelle ?? '—' }}</div></div>
                <div class="col-6 col-lg-2">
                    <div class="ev-note">Évaluateur (N+1)</div>
                    @if ($fiche->evaluateur)
                        <div>{{ $fiche->evaluateur->prenom }} {{ $fiche->evaluateur->nom }}</div>
                    @else
                        <div class="text-danger fw-semibold">À désigner par les RH</div>
                    @endif
                    @if ($droits['gerer'])
                        <a href="#" class="small" data-bs-toggle="modal" data-bs-target="#modalEvaluateur">Changer</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Aide SMART --}}
    <div class="ev-carte">
        <div class="ev-carte-entete" role="button" data-bs-toggle="collapse" data-bs-target="#aideSmart" aria-expanded="false">
            <h6><i class="bx bx-help-circle me-1"></i> Comment rédiger un objectif SMART</h6>
            <span class="ev-note">{{ $min }} à {{ $max }} objectifs par sous-dimension · <i class="bx bx-chevron-down"></i></span>
        </div>
        <div class="collapse" id="aideSmart">
            <div class="ev-corps py-2">
                <table class="ev-table">
                    @foreach ($smart as [$l, $nom, $def, $champ])
                        <tr>
                            <td style="width: 34px;"><span class="ev-code">{{ $l }}</span></td>
                            <td><strong>{{ $nom }}</strong> — {{ $def }}<div class="ev-note">{{ $champ }}</div></td>
                        </tr>
                    @endforeach
                </table>
                <div class="ev-note mt-2">Exemple : « Atteindre 300 M FCFA de primes encaissées sur mon portefeuille au 31/12/{{ $exercice }} » — indicateur : primes encaissées (FCFA) ; cible : 300 000 000.</div>
            </div>
        </div>
    </div>

    {{-- Objectifs par dimension et sous-dimension --}}
    @foreach ($fiche->dimensions() as $dim)
        <div class="ev-carte">
            <div class="ev-carte-entete">
                <div>
                    <h6><span class="ev-code me-1">{{ $dim['code'] }}</span> {{ $dim['libelle'] }}</h6>
                    @if ($dim['definition'])<span class="ev-aide">{{ $dim['definition'] }}</span>@endif
                </div>
                <span class="ev-badge ev-neutre">{{ \App\Services\Evaluation\ReferentielService::pourcent($dim['ponderation']) }} du score</span>
            </div>
            @foreach ($dim['sous_dimensions'] as $sd)
                @php $liste = $objectifs[$sd['code']] ?? collect(); $etat = $controle['sous_dimensions'][$sd['code']] ?? ['n' => 0, 'ok' => false]; @endphp
                <div class="ev-sd" id="sd-{{ $sd['code'] }}">
                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                        <div>
                            <span class="ev-code">{{ $sd['code'] }}</span>
                            <strong class="ms-1" style="font-size: 13.5px;">{{ $sd['libelle'] }}</strong>
                            @if ($sd['description'])<div class="ev-note mt-1">{{ $sd['description'] }}</div>@endif
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="ev-badge {{ $etat['ok'] ? 'ev-ok' : 'ev-ko' }}" title="{{ $min }} à {{ $max }} objectifs attendus">{{ $etat['n'] }} / {{ $max }}</span>
                            @if ($droits['modifier'] && $etat['n'] < $max)
                                <button type="button" class="btn btn-sm btn-outline-success" data-ev-ajouter="{{ $sd['code'] }}"><i class="bx bx-plus"></i> Ajouter</button>
                            @endif
                        </div>
                    </div>

                    @forelse ($liste as $o)
                        <div class="ev-obj {{ $o->impose ? 'ev-impose' : '' }}">
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <span class="ev-code">{{ $o->code }}</span>
                                    @if ($o->impose)<span class="ev-badge ev-or ms-1"><i class="bx bx-lock-alt"></i> Imposé d'office</span>@endif
                                    <div class="ev-obj-libelle mt-1">{{ $o->libelle }}</div>
                                </div>
                                @if ($droits['modifier'] && ! $o->impose)
                                    <div class="text-nowrap">
                                        <button type="button" class="btn btn-sm btn-light border" title="Modifier"
                                                data-ev-modifier="{{ json_encode(['id' => $o->id, 'code' => $o->code, 'echeance' => $o->echeance->format('Y-m-d')] + $o->only(['sous_dimension_code', 'axe_strategique_code', 'libelle', 'indicateur', 'cible'])) }}"><i class="bx bx-edit"></i></button>
                                        <form method="POST" action="{{ route('evaluations.fiches.objectifs.destroy', [$fiche, $o]) }}" class="d-inline" onsubmit="return confirm('Supprimer l\'objectif {{ $o->code }} ?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-light border text-danger" title="Supprimer"><i class="bx bx-trash"></i></button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                            <div class="ev-obj-meta">
                                <span><b>Indicateur :</b> {{ $o->indicateur }}</span>
                                <span><b>Cible :</b> {{ $o->cible }}</span>
                                <span><b>Échéance :</b> {{ $o->echeance->format('d/m/Y') }}</span>
                                <span><b>Rattachement :</b> {{ $o->axe_strategique_code }}{{ isset($axes[$o->axe_strategique_code]) ? ' – ' . $axes[$o->axe_strategique_code]['chantier'] : '' }}</span>
                            </div>
                            @if ($phaseEval)
                                @php $ev = $o->evaluation; @endphp
                                <div class="ev-eval row g-3">
                                    @if ($droits['autoevaluer'])
                                        <div class="col-md-4">
                                            <div class="ev-eval-titre">Mon autoévaluation</div>
                                            <select name="evaluations[{{ $o->id }}][note]" form="formEval" class="form-select form-select-sm">
                                                <option value="">Note…</option>
                                                @foreach ($bareme as $n => $b)<option value="{{ $n }}" @selected((string) old("evaluations.$o->id.note", $ev?->note_auto) === (string) $n)>{{ $libNote($n) }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="ev-eval-titre">Commentaire <span class="text-danger">*</span></div>
                                            <textarea name="evaluations[{{ $o->id }}][commentaire]" form="formEval" class="form-control form-control-sm" rows="2" maxlength="2000" placeholder="Résultat obtenu, faits marquants…">{{ old("evaluations.$o->id.commentaire", $ev?->commentaire_auto) }}</textarea>
                                        </div>
                                    @elseif ($droits['voirAuto'] && ($ev?->note_auto !== null || $ev?->commentaire_auto))
                                        <div class="{{ $droits['voirN1'] ? 'col-md-6' : 'col-12' }}">
                                            <div class="ev-eval-titre">Autoévaluation <span class="fw-normal text-lowercase">(ne compte pas dans le score)</span></div>
                                            <div class="ev-eval-note">{{ $libNote($ev?->note_auto) ?? '—' }}</div>
                                            <div class="ev-eval-com">{{ $ev?->commentaire_auto }}</div>
                                        </div>
                                    @endif

                                    @if ($droits['evaluer'])
                                        <div class="col-md-6">
                                            <div class="ev-eval-titre">Note N+1</div>
                                            <select name="evaluations[{{ $o->id }}][note]" form="formEval" class="form-select form-select-sm mb-2">
                                                <option value="">Note…</option>
                                                @foreach ($bareme as $n => $b)<option value="{{ $n }}" @selected((string) old("evaluations.$o->id.note", $ev?->note_n1) === (string) $n)>{{ $libNote($n) }}</option>@endforeach
                                            </select>
                                            <textarea name="evaluations[{{ $o->id }}][commentaire]" form="formEval" class="form-control form-control-sm" rows="2" maxlength="2000" placeholder="Commentaire obligatoire">{{ old("evaluations.$o->id.commentaire", $ev?->commentaire_n1) }}</textarea>
                                            @if ($o->impose)
                                                <div class="mt-2">
                                                    <div class="ev-eval-titre">Reporting du contrôleur permanent (DAICIC) <span class="text-danger">*</span></div>
                                                    @if ($ev?->piece_jointe)
                                                        <div class="small mb-1"><i class="bx bx-paperclip"></i> <a href="{{ route('evaluations.fiches.piece', [$fiche, $o]) }}">{{ $ev->piece_jointe_nom }}</a> · <span class="ev-note">joindre un autre fichier pour le remplacer</span></div>
                                                    @endif
                                                    <input type="file" name="pieces[{{ $o->id }}]" form="formEval" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.png,.jpg,.jpeg">
                                                </div>
                                            @endif
                                        </div>
                                    @elseif ($droits['voirN1'] && ($ev?->note_n1 !== null || $ev?->commentaire_n1 || $ev?->piece_jointe))
                                        <div class="col-md-6">
                                            <div class="ev-eval-titre">Évaluation N+1</div>
                                            <div class="ev-eval-note">{{ $libNote($ev?->note_n1) ?? '—' }}</div>
                                            <div class="ev-eval-com">{{ $ev?->commentaire_n1 }}</div>
                                            @if ($ev?->piece_jointe)
                                                <div class="small mt-1"><i class="bx bx-paperclip"></i> <a href="{{ route('evaluations.fiches.piece', [$fiche, $o]) }}">{{ $ev->piece_jointe_nom }}</a></div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="ev-vide">Aucun objectif. Au moins {{ $min }} objectif{{ $min > 1 ? 's' : '' }} attendu{{ $min > 1 ? 's' : '' }}.</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    @endforeach

    {{-- Plan de développement (N+1) --}}
    @if ($droits['evaluer'] || ($droits['voirN1'] && $fiche->plan_developpement))
        <div class="ev-carte">
            <div class="ev-carte-entete">
                <div>
                    <h6><i class="bx bx-trending-up me-1"></i> Plan de développement</h6>
                    <span class="ev-aide">Formations, accompagnement, missions à confier pour l'année suivante.</span>
                </div>
            </div>
            <div class="ev-corps">
                @if ($droits['evaluer'])
                    <textarea name="plan_developpement" form="formEval" class="form-control" rows="4" maxlength="5000" placeholder="Ex. : formation au management d'équipe au 1er semestre ; binôme avec un responsable senior.">{{ old('plan_developpement', $fiche->plan_developpement) }}</textarea>
                @else
                    <div class="ev-eval-com">{{ $fiche->plan_developpement }}</div>
                @endif
            </div>
        </div>
    @endif

    {{-- Journal --}}
    <div class="ev-carte">
        <div class="ev-carte-entete" role="button" data-bs-toggle="collapse" data-bs-target="#journal" aria-expanded="false">
            <h6><i class="bx bx-history me-1"></i> Historique de la fiche</h6>
            <span class="ev-note">{{ $fiche->historique->count() }} événement(s) · <i class="bx bx-chevron-down"></i></span>
        </div>
        <div class="collapse" id="journal">
            <ul class="ev-corps list-unstyled ev-journal mb-0 py-2">
                @foreach ($fiche->historique as $h)
                    <li>
                        <span class="ev-note">{{ $h->created_at->format('d/m/Y H:i') }} · {{ $h->user?->name ?? 'Système' }}</span><br>
                        <strong>{{ $champs[$h->champ] ?? $h->champ }}</strong> :
                        @if ($h->champ === 'statut' || $h->champ === 'evaluateur')
                            {{ $valeur($h->ancienne_valeur) ?? '—' }} → {{ $valeur($h->nouvelle_valeur) ?? '—' }}
                        @else
                            {{ $h->nouvelle_valeur ?? $h->ancienne_valeur }}
                        @endif
                        @if ($h->motif)<div class="ev-note">Motif : {{ $h->motif }}</div>@endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Barre d'actions --}}
    @if ($saisieEval)
        <form id="formEval" method="POST" enctype="multipart/form-data" action="{{ $droits['evaluer'] ? route('evaluations.fiches.evaluation-n1', $fiche) : route('evaluations.fiches.autoevaluation', $fiche) }}">
            @csrf @method('PUT')
        </form>
        <div class="ev-actions d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small">
                <span class="{{ $nbNotes === $fiche->objectifs->count() ? 'text-success' : 'text-muted' }}"><i class="bx bx-list-check"></i> {{ $nbNotes }} / {{ $fiche->objectifs->count() }} objectifs notés</span>
                <span class="ev-note d-none d-md-block">Pensez à enregistrer régulièrement : rien n'est transmis avant la soumission.</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button form="formEval" name="action" value="enregistrer" class="btn btn-light border"><i class="bx bx-save"></i> Enregistrer</button>
                <button form="formEval" name="action" value="soumettre" class="btn btn-ev"
                        onclick="return confirm('{{ $droits['evaluer'] ? 'Soumettre l\'évaluation aux RH ? Vous ne pourrez plus la modifier.' : 'Soumettre votre autoévaluation à votre N+1 ? Vous ne pourrez plus la modifier.' }}');">
                    <i class="bx bx-send"></i> {{ $droits['evaluer'] ? 'Soumettre l\'évaluation' : 'Soumettre mon autoévaluation' }}
                </button>
            </div>
        </div>
    @elseif ($droits['soumettre'] || $droits['valider'] || ($droits['gerer'] && in_array($fiche->statut, [Fiche::OBJ_SOUMIS, Fiche::OBJ_VALIDES], true)))
        <div class="ev-actions d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small">
                @if ($controle['ok'])
                    <span class="text-success"><i class="bx bx-check-circle"></i> Chaque sous-dimension a entre {{ $min }} et {{ $max }} objectifs.</span>
                @else
                    <span class="text-danger"><i class="bx bx-error-circle"></i> {{ count($controle['erreurs']) }} sous-dimension(s) incomplète(s) :</span>
                    <span class="ev-note">{{ implode(' · ', $controle['erreurs']) }}</span>
                @endif
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @if ($droits['soumettre'])
                    <form method="POST" action="{{ route('evaluations.fiches.soumettre', $fiche) }}" onsubmit="return confirm('Soumettre vos objectifs à votre N+1 ? Vous ne pourrez plus les modifier, sauf s\'il vous les renvoie.');">
                        @csrf
                        <button class="btn btn-ev" @disabled(! $controle['ok'] || ! $fiche->evaluateur_id)><i class="bx bx-send"></i> Soumettre à mon N+1</button>
                    </form>
                @endif
                @if ($droits['valider'])
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalRenvoyer"><i class="bx bx-undo"></i> Renvoyer au collaborateur</button>
                    <form method="POST" action="{{ route('evaluations.fiches.valider', $fiche) }}" onsubmit="return confirm('Valider ces objectifs ? Ils seront verrouillés jusqu\'à l\'évaluation.');">
                        @csrf
                        <button class="btn btn-ev" @disabled(! $controle['ok'])><i class="bx bx-check"></i> Valider les objectifs</button>
                    </form>
                @endif
                @if ($droits['gerer'] && in_array($fiche->statut, [Fiche::OBJ_SOUMIS, Fiche::OBJ_VALIDES], true))
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalRouvrir"><i class="bx bx-lock-open-alt"></i> Rouvrir la fiche</button>
                @endif
            </div>
        </div>
    @endif
</div>

{{-- Modale : ajout / modification d'un objectif --}}
@if ($droits['modifier'])
<div class="modal fade" id="modalObjectif" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form method="POST" class="modal-content" id="formObjectif" data-store="{{ route('evaluations.fiches.objectifs.store', $fiche) }}" data-update="{{ url('evaluations/fiches/' . $fiche->id . '/objectifs') }}">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" name="_objectif_id" value="">
            <div class="modal-header">
                <h5 class="modal-title" id="titreObjectif">Nouvel objectif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Sous-dimension</label>
                        <select name="sous_dimension_code" class="form-select" required>
                            @foreach ($fiche->dimensions() as $dim)
                                <optgroup label="{{ $dim['code'] }} — {{ $dim['libelle'] }}">
                                    @foreach ($dim['sous_dimensions'] as $sd)
                                        <option value="{{ $sd['code'] }}">{{ $sd['code'] }} — {{ $sd['libelle'] }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rattachement stratégique <span class="ev-note">(R)</span></label>
                        <select name="axe_strategique_code" class="form-select" required>
                            @if ($axes->count() !== 1)<option value="">Choisir…</option>@endif
                            @foreach ($axes as $a)
                                <option value="{{ $a['code'] }}">{{ $a['code'] }} – {{ $a['chantier'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Objectif SMART <span class="ev-note">(S)</span></label>
                        <textarea name="libelle" class="form-control" rows="3" maxlength="500" required placeholder="Ex. : Traiter 95 % des réclamations clients en moins de 5 jours ouvrés"></textarea>
                        <div class="ev-note">Quoi, sur quel périmètre, pour quel résultat. Une phrase précise.</div>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Indicateur (KPI) <span class="ev-note">(M)</span></label>
                        <input name="indicateur" class="form-control" maxlength="255" required placeholder="Ex. : % réclamations traitées en moins de 5 j">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cible <span class="ev-note">(M)</span></label>
                        <input name="cible" class="form-control" maxlength="150" required placeholder="Ex. : 95 %">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Échéance <span class="ev-note">(T)</span></label>
                        <input type="date" name="echeance" class="form-control" min="{{ $exercice }}-01-01" max="{{ $exercice }}-12-31" value="{{ $exercice }}-12-31" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Annuler</button>
                <button class="btn btn-ev">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endif

@if ($droits['valider'])
<div class="modal fade" id="modalRenvoyer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('evaluations.fiches.renvoyer', $fiche) }}" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Renvoyer les objectifs</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label">Commentaire pour {{ $fiche->nom_complet }}</label>
                <textarea name="commentaire" class="form-control" rows="4" required minlength="5" placeholder="Ce qu'il faut revoir : objectif trop vague, cible manquante…">{{ old('commentaire') }}</textarea>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Annuler</button><button class="btn btn-danger">Renvoyer</button></div>
        </form>
    </div>
</div>
@endif

@if ($droits['gerer'])
<div class="modal fade" id="modalEvaluateur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.evaluations.fiches.evaluateur', $fiche) }}" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header"><h5 class="modal-title">Évaluateur (N+1)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label">Évaluateur de {{ $fiche->nom_complet }}</label>
                <select name="evaluateur_id" class="form-select">
                    <option value="">— Aucun —</option>
                    @foreach ($evaluateurs as $a)
                        <option value="{{ $a->id }}" @selected($a->id == $fiche->evaluateur_id)>{{ $a->nom }} {{ $a->prenom }} ({{ $a->matricule }})</option>
                    @endforeach
                </select>
                <label class="form-label mt-3">Motif <span class="ev-note">(facultatif, conservé dans l'historique)</span></label>
                <input name="motif" class="form-control" maxlength="500">
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Annuler</button><button class="btn btn-ev">Enregistrer</button></div>
        </form>
    </div>
</div>
<div class="modal fade" id="modalRouvrir" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.evaluations.fiches.rouvrir', $fiche) }}" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Rouvrir la fiche</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small mb-2">La fiche repasse en saisie : le collaborateur pourra modifier ses objectifs puis les soumettre de nouveau.</p>
                <label class="form-label">Motif</label>
                <textarea name="motif" class="form-control" rows="3" required minlength="5"></textarea>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">Annuler</button><button class="btn btn-ev">Rouvrir</button></div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('formObjectif');
        if (!form) return;
        var modale = new bootstrap.Modal(document.getElementById('modalObjectif'));
        var champ = function (n) { return form.querySelector('[name="' + n + '"]'); };
        var exercice = '{{ $exercice }}';

        function ouvrir(donnees) {
            var edition = !!donnees.id;
            form.action = edition ? form.dataset.update + '/' + donnees.id : form.dataset.store;
            champ('_method').value = edition ? 'PUT' : 'POST';
            champ('_objectif_id').value = donnees.id || '';
            document.getElementById('titreObjectif').textContent = edition ? 'Modifier l\'objectif ' + (donnees.code || '') : 'Nouvel objectif';
            ['sous_dimension_code', 'axe_strategique_code', 'libelle', 'indicateur', 'cible', 'echeance'].forEach(function (n) {
                if (donnees[n] !== undefined && donnees[n] !== null) champ(n).value = donnees[n];
                else if (n === 'echeance') champ(n).value = exercice + '-12-31';
                else if (n !== 'sous_dimension_code' && n !== 'axe_strategique_code') champ(n).value = '';
            });
            modale.show();
        }

        document.querySelectorAll('[data-ev-ajouter]').forEach(function (b) {
            b.addEventListener('click', function () { ouvrir({ sous_dimension_code: b.dataset.evAjouter }); });
        });
        document.querySelectorAll('[data-ev-modifier]').forEach(function (b) {
            b.addEventListener('click', function () { ouvrir(JSON.parse(b.dataset.evModifier)); });
        });

        // Après une erreur de validation : rouvrir la modale avec la saisie
        @if ($errors->any() && old('libelle') !== null)
            ouvrir({!! json_encode(array_merge(request()->old(), ['id' => request()->old('_objectif_id')]), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!});
        @endif
    });
</script>
@endpush
