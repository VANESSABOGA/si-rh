@extends('layouts.main')

@section('content')
@php
    $pct = fn ($f) => rtrim(rtrim(number_format($f * 100, 4, '.', ''), '0'), '.');
    $num = fn ($n) => rtrim(rtrim(number_format((float) $n, 4, '.', ''), '0'), '.');
    $toutOk = collect($controles)->every(fn ($c) => $c['ok']);
@endphp
@include('evaluations.partials.styles')

<div class="page-content">

    <div class="ev-entete d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4>Paramètres de l'évaluation</h4>
            <p>Référentiels du module Objectifs &amp; Évaluation : dimensions, barème, tranches, objectifs stratégiques.</p>
        </div>
        <a href="{{ route('admin.evaluations.campagnes.index') }}" class="btn btn-sm btn-light"><i class="bx bx-flag"></i> Campagnes</a>
    </div>

    @include('evaluations.partials.messages')

    <div class="alert alert-light border d-flex gap-2 align-items-start" style="font-size: 13px;">
        <i class="bx bx-lock-alt fs-5 text-secondary"></i>
        <div>Ces paramètres s'appliquent aux <strong>prochaines</strong> campagnes. Une campagne déjà ouverte garde la copie figée
            des paramètres prise à son ouverture (règle RG-03).</div>
    </div>

    <div class="ev-sommaire mb-3">
        <a href="#controles">Contrôles</a><a href="#generaux">Paramètres généraux</a><a href="#dimensions">Dimensions</a>
        <a href="#sous-dimensions">Sous-dimensions</a><a href="#bareme">Barème</a><a href="#tranches">Tranches</a>
        <a href="#axes">Objectifs stratégiques</a><a href="#imposes">Objectifs imposés</a>
    </div>

    {{-- CONTRÔLES --}}
    <div class="ev-carte" id="controles">
        <div class="ev-carte-entete">
            <h6><i class="bx bx-check-shield me-1"></i> Contrôles avant ouverture d'une campagne</h6>
            <span class="ev-badge {{ $toutOk ? 'ev-ok' : 'ev-ko' }}">
                <i class="bx {{ $toutOk ? 'bx-check' : 'bx-x' }}"></i>{{ $toutOk ? 'Paramétrage cohérent' : 'À corriger avant ouverture' }}
            </span>
        </div>
        <div class="ev-corps py-2">
            <table class="ev-table">
                @foreach ($controles as $c)
                    <tr>
                        <td style="width: 70px;"><span class="ev-code">{{ $c['code'] }}</span></td>
                        <td>{{ $c['libelle'] }}<div class="ev-note">{{ $c['detail'] }}</div></td>
                        <td class="text-end"><span class="ev-badge {{ $c['ok'] ? 'ev-ok' : 'ev-ko' }}">{{ $c['ok'] ? 'OK' : 'À corriger' }}</span></td>
                    </tr>
                @endforeach
            </table>
            <div class="ev-note mt-2">Objectifs stratégiques contrôlés pour l'exercice {{ $exercice }}.
                @foreach ($axes->pluck('exercice')->unique()->sort() as $ex)
                    @if ($ex != $exercice) <a href="?exercice={{ $ex }}#controles">Voir {{ $ex }}</a> @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- A. PARAMÈTRES GÉNÉRAUX --}}
    <form method="POST" action="{{ route('admin.evaluations.parametres.generaux') }}" class="ev-carte" id="generaux">
        @csrf @method('PUT')
        <div class="ev-carte-entete">
            <h6>Paramètres généraux</h6>
            <button class="btn btn-sm btn-ev">Enregistrer</button>
        </div>
        <div class="ev-corps py-2">
            <table class="ev-table">
                <thead><tr><th>Code</th><th>Paramètre</th><th>Valeur</th><th>Commentaire</th></tr></thead>
                @foreach ($parametres as $p)
                    <tr>
                        <td><span class="ev-code">{{ $p->code }}</span></td>
                        <td>{{ $p->libelle }}</td>
                        <td style="width: 120px;">
                            <input type="number" step="{{ $p->code === 'P_SEUIL_ECART' ? '0.5' : '1' }}" class="form-control form-control-sm"
                                   name="parametres[{{ $p->code }}]" value="{{ old('parametres.' . $p->code, $num($p->valeur)) }}" required>
                        </td>
                        <td class="ev-note">{{ $p->commentaire }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </form>

    {{-- B. DIMENSIONS --}}
    <form method="POST" action="{{ route('admin.evaluations.parametres.dimensions') }}" class="ev-carte" id="dimensions">
        @csrf @method('PUT')
        <div class="ev-carte-entete">
            <div>
                <h6>Dimensions et pondérations</h6>
                <span class="ev-aide">La somme des pondérations des dimensions actives doit faire 100 % (RG-01).</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="ev-note">Total : <span class="ev-total" data-total="dimensions">—</span></span>
                <button class="btn btn-sm btn-ev">Enregistrer</button>
            </div>
        </div>
        <div class="ev-corps py-2">
            <table class="ev-table">
                <thead><tr><th>Code</th><th>Libellé</th><th>Définition</th><th>Description</th><th>Pondération (%)</th><th>Ordre</th><th>Active</th></tr></thead>
                @foreach ($dimensions as $d)
                    <tr>
                        <td><span class="ev-code">{{ $d->code }}</span></td>
                        <td style="min-width: 180px;"><input class="form-control form-control-sm" name="dimensions[{{ $d->id }}][libelle]" value="{{ old("dimensions.$d->id.libelle", $d->libelle) }}" required></td>
                        <td style="min-width: 220px;"><textarea class="form-control form-control-sm" rows="3" name="dimensions[{{ $d->id }}][definition]">{{ old("dimensions.$d->id.definition", $d->definition) }}</textarea></td>
                        <td style="min-width: 260px;"><textarea class="form-control form-control-sm" rows="3" name="dimensions[{{ $d->id }}][description]">{{ old("dimensions.$d->id.description", $d->description) }}</textarea></td>
                        <td><input type="number" step="0.0001" min="0" max="100" class="form-control form-control-sm ev-pourcent" data-groupe="dimensions"
                                   name="dimensions[{{ $d->id }}][ponderation]" value="{{ old("dimensions.$d->id.ponderation", $pct($d->ponderation)) }}" required></td>
                        <td style="width: 70px;"><input type="number" min="1" class="form-control form-control-sm" name="dimensions[{{ $d->id }}][ordre]" value="{{ old("dimensions.$d->id.ordre", $d->ordre) }}"></td>
                        <td class="text-center">
                            <input type="hidden" name="dimensions[{{ $d->id }}][actif]" value="0">
                            <input type="checkbox" class="form-check-input" name="dimensions[{{ $d->id }}][actif]" value="1" @checked(old("dimensions.$d->id.actif", $d->actif))>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </form>

    {{-- C. SOUS-DIMENSIONS --}}
    <div class="ev-carte" id="sous-dimensions">
        <form method="POST" action="{{ route('admin.evaluations.parametres.sous-dimensions') }}">
            @csrf @method('PUT')
            <div class="ev-carte-entete">
                <div>
                    <h6>Sous-dimensions</h6>
                    <span class="ev-aide">Dans chaque dimension, les poids des sous-dimensions actives totalisent 100 % (RG-02). 1/3 = 33,3333.</span>
                </div>
                <button class="btn btn-sm btn-ev">Enregistrer</button>
            </div>
            <div class="ev-corps py-2">
                <table class="ev-table">
                    <thead><tr><th>Code</th><th>Libellé</th><th>Description / attendus</th><th>Poids (%)</th><th>Active</th></tr></thead>
                    @foreach ($dimensions as $d)
                        <tr>
                            <td colspan="5" class="pt-3">
                                <strong style="color: var(--ev-green);">{{ $d->code }} — {{ $d->libelle }}</strong>
                                <span class="ev-note ms-2">Total : <span class="ev-total" data-total="dim-{{ $d->id }}">—</span></span>
                            </td>
                        </tr>
                        @foreach ($d->sousDimensions as $s)
                            <tr>
                                <td><span class="ev-code">{{ $s->code }}</span></td>
                                <td style="min-width: 220px;"><input class="form-control form-control-sm" name="sous_dimensions[{{ $s->id }}][libelle]" value="{{ old("sous_dimensions.$s->id.libelle", $s->libelle) }}" required></td>
                                <td style="min-width: 320px;"><textarea class="form-control form-control-sm" rows="2" name="sous_dimensions[{{ $s->id }}][description]">{{ old("sous_dimensions.$s->id.description", $s->description) }}</textarea></td>
                                <td><input type="number" step="0.0001" min="0" max="100" class="form-control form-control-sm ev-pourcent" data-groupe="dim-{{ $d->id }}"
                                           name="sous_dimensions[{{ $s->id }}][poids]" value="{{ old("sous_dimensions.$s->id.poids", $pct($s->poids)) }}" required></td>
                                <td class="text-center">
                                    <input type="hidden" name="sous_dimensions[{{ $s->id }}][actif]" value="0">
                                    <input type="checkbox" class="form-check-input" name="sous_dimensions[{{ $s->id }}][actif]" value="1" @checked(old("sous_dimensions.$s->id.actif", $s->actif))>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </table>
            </div>
        </form>
        <form method="POST" action="{{ route('admin.evaluations.parametres.sous-dimensions.store') }}" class="border-top px-3 py-3">
            @csrf
            <div class="ev-note mb-2">Ajouter une sous-dimension</div>
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <select name="dimension_id" class="form-select form-select-sm" required>
                        @foreach ($dimensions as $d)<option value="{{ $d->id }}">{{ $d->code }} — {{ $d->libelle }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2"><input name="code" class="form-control form-control-sm" placeholder="Code (ex. VC-04)" required></div>
                <div class="col-md-4"><input name="libelle" class="form-control form-control-sm" placeholder="Libellé" required></div>
                <div class="col-md-2"><input type="number" step="0.0001" min="0" max="100" name="poids" class="form-control form-control-sm" placeholder="Poids %" required></div>
                <div class="col-md-1"><button class="btn btn-sm btn-outline-secondary w-100">Ajouter</button></div>
            </div>
        </form>
    </div>

    <div class="row g-3">
        {{-- D. BARÈME --}}
        <div class="col-xl-6">
            <form method="POST" action="{{ route('admin.evaluations.parametres.bareme') }}" class="ev-carte h-100" id="bareme">
                @csrf @method('PUT')
                <div class="ev-carte-entete">
                    <div>
                        <h6>Barème de notation</h6>
                        <span class="ev-aide">Points = note × 100 / {{ $num($noteMax) }} (RG-19).</span>
                    </div>
                    <button class="btn btn-sm btn-ev">Enregistrer</button>
                </div>
                <div class="ev-corps py-2">
                    <table class="ev-table">
                        <thead><tr><th>Note</th><th>Libellé</th><th>Lecture</th><th class="text-end">Points</th></tr></thead>
                        @foreach ($bareme as $b)
                            <tr>
                                <td><span class="ev-code">{{ $b->note }}</span></td>
                                <td><input class="form-control form-control-sm" name="bareme[{{ $b->id }}][libelle]" value="{{ old("bareme.$b->id.libelle", $b->libelle) }}" required></td>
                                <td><input class="form-control form-control-sm" name="bareme[{{ $b->id }}][lecture]" value="{{ old("bareme.$b->id.lecture", $b->lecture) }}"></td>
                                <td class="text-end fw-semibold">{{ $num(\App\Services\Evaluation\ReferentielService::points($b->note, $noteMax)) }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </form>
        </div>

        {{-- E. TRANCHES --}}
        <div class="col-xl-6">
            <form method="POST" action="{{ route('admin.evaluations.parametres.tranches') }}" class="ev-carte h-100" id="tranches">
                @csrf @method('PUT')
                <div class="ev-carte-entete">
                    <div>
                        <h6>Tranches de performance</h6>
                        <span class="ev-aide">Tranche = dernière dont la borne basse est ≤ score global (RG-13).</span>
                    </div>
                    <button class="btn btn-sm btn-ev">Enregistrer</button>
                </div>
                <div class="ev-corps py-2">
                    <table class="ev-table">
                        <thead><tr><th>Code</th><th>Tranche</th><th>À partir de (/100)</th><th>Ancienne échelle</th></tr></thead>
                        @foreach ($tranches as $t)
                            <tr>
                                <td><span class="ev-code">{{ $t->code }}</span></td>
                                <td><input class="form-control form-control-sm" name="tranches[{{ $t->id }}][libelle]" value="{{ old("tranches.$t->id.libelle", $t->libelle) }}" required></td>
                                <td style="width: 130px;"><input type="number" step="0.000001" min="0" max="100" class="form-control form-control-sm" name="tranches[{{ $t->id }}][borne_min]" value="{{ old("tranches.$t->id.borne_min", $num($t->borne_min)) }}" required></td>
                                <td style="width: 110px;"><input class="form-control form-control-sm" name="tranches[{{ $t->id }}][equivalence]" value="{{ old("tranches.$t->id.equivalence", $t->equivalence) }}"></td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </form>
        </div>
    </div>

    {{-- F. OBJECTIFS STRATÉGIQUES --}}
    <div class="ev-carte mt-3" id="axes">
        <div class="ev-carte-entete">
            <div>
                <h6>Objectifs stratégiques</h6>
                <span class="ev-aide">Chaque objectif individuel y est rattaché (critère R du SMART). À mettre à jour à chaque exercice.</span>
            </div>
        </div>
        <div class="ev-corps py-2">
            <table class="ev-table">
                <thead><tr><th>Code</th><th>Exercice</th><th>Axe stratégique</th><th>Chantier / objectif</th><th>Actif</th><th></th></tr></thead>
                @foreach ($axes as $a)
                    <tr>
                        <form method="POST" action="{{ route('admin.evaluations.parametres.axes.update', $a) }}" id="axe-{{ $a->id }}">@csrf @method('PUT')</form>
                        <td><span class="ev-code">{{ $a->code }}</span></td>
                        <td style="width: 100px;"><input form="axe-{{ $a->id }}" type="number" class="form-control form-control-sm" name="exercice" value="{{ $a->exercice }}" required></td>
                        <td><input form="axe-{{ $a->id }}" class="form-control form-control-sm" name="axe" value="{{ $a->axe }}" required></td>
                        <td><input form="axe-{{ $a->id }}" class="form-control form-control-sm" name="chantier" value="{{ $a->chantier }}" required></td>
                        <td class="text-center">
                            <input form="axe-{{ $a->id }}" type="hidden" name="actif" value="0">
                            <input form="axe-{{ $a->id }}" type="checkbox" class="form-check-input" name="actif" value="1" @checked($a->actif)>
                        </td>
                        <td class="text-end text-nowrap">
                            <button form="axe-{{ $a->id }}" class="btn btn-sm btn-ev">Enregistrer</button>
                            <form method="POST" action="{{ route('admin.evaluations.parametres.axes.destroy', $a) }}" class="d-inline"
                                  onsubmit="return confirm('Supprimer l\'objectif stratégique {{ $a->code }} ?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bx bx-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
            <form method="POST" action="{{ route('admin.evaluations.parametres.axes.store') }}" class="border-top pt-3 mt-2">
                @csrf
                <div class="ev-note mb-2">Ajouter un objectif stratégique</div>
                <div class="row g-2">
                    <div class="col-md-2"><input name="code" class="form-control form-control-sm" placeholder="Code (ex. PBT-02)" required></div>
                    <div class="col-md-1"><input type="number" name="exercice" class="form-control form-control-sm" value="{{ $exercice }}" required></div>
                    <div class="col-md-4"><input name="axe" class="form-control form-control-sm" placeholder="Axe stratégique" required></div>
                    <div class="col-md-4"><input name="chantier" class="form-control form-control-sm" placeholder="Chantier / objectif stratégique" required></div>
                    <div class="col-md-1"><button class="btn btn-sm btn-outline-secondary w-100">Ajouter</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- H. OBJECTIFS IMPOSÉS --}}
    <div class="ev-carte" id="imposes">
        <div class="ev-carte-entete">
            <div>
                <h6>Objectifs imposés d'office</h6>
                <span class="ev-aide">Créés automatiquement dans les fiches des catégories cochées, ni modifiables ni supprimables par le collaborateur ou le N+1 (RG-20).</span>
            </div>
        </div>
        @foreach ($imposes as $o)
            <form method="POST" action="{{ route('admin.evaluations.parametres.imposes.update', $o) }}" class="ev-corps {{ $loop->first ? '' : 'border-top' }}">
                @csrf @method('PUT')
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="ev-code">{{ $o->code }}</span>
                    <div class="d-flex align-items-center gap-3">
                        <label class="form-check mb-0">
                            <input type="hidden" name="actif" value="0">
                            <input type="checkbox" class="form-check-input" name="actif" value="1" @checked($o->actif)> <span class="small">Actif</span>
                        </label>
                        <button class="btn btn-sm btn-ev">Enregistrer</button>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-md-8">
                        <label class="ev-note">Objectif SMART</label>
                        <textarea name="libelle" class="form-control form-control-sm" rows="2" required>{{ $o->libelle }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="ev-note">Indicateur (KPI) / source</label>
                        <textarea name="indicateur" class="form-control form-control-sm" rows="2" required>{{ $o->indicateur }}</textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="ev-note">Sous-dimension</label>
                        <select name="sous_dimension_id" class="form-select form-select-sm">
                            @foreach ($sousDims as $s)<option value="{{ $s->id }}" @selected($s->id === $o->sous_dimension_id)>{{ $s->code }} — {{ $s->libelle }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="ev-note">Rattachement stratégique</label>
                        <select name="axe_strategique_id" class="form-select form-select-sm">
                            <option value="">—</option>
                            @foreach ($axes as $a)<option value="{{ $a->id }}" @selected($a->id === $o->axe_strategique_id)>{{ $a->code }} – {{ $a->chantier }} ({{ $a->exercice }})</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="ev-note">Cible</label>
                        <input name="cible" class="form-control form-control-sm" value="{{ $o->cible }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="ev-note">Échéance (jj/mm)</label>
                        <input name="echeance" class="form-control form-control-sm" value="{{ $o->echeance }}" required>
                    </div>
                    <div class="col-12">
                        <label class="ev-note d-block mb-1">Catégories de poste concernées</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($rangs as $r)
                                <label class="form-check mb-0 small">
                                    <input type="checkbox" class="form-check-input" name="populations[]" value="{{ $r->code }}" @checked(in_array($r->code, $o->populations ?? [], true))>
                                    {{ $r->libelle }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>
        @endforeach
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Totaux en direct des pondérations (RG-01) et des poids par dimension (RG-02)
    document.addEventListener('DOMContentLoaded', function () {
        const majTotaux = () => {
            document.querySelectorAll('[data-total]').forEach(function (cible) {
                const groupe = cible.dataset.total;
                let total = 0;
                document.querySelectorAll('[data-groupe="' + groupe + '"]').forEach(function (champ) {
                    const ligne = champ.closest('tr');
                    const actif = ligne ? ligne.querySelector('input[type=checkbox]') : null;
                    if (!actif || actif.checked) total += parseFloat(champ.value || 0);
                });
                const ok = Math.abs(total - 100) <= 0.05;
                cible.textContent = total.toLocaleString('fr-FR', { maximumFractionDigits: 4 }) + ' %';
                cible.style.color = ok ? '#146c43' : '#b02a37';
            });
        };
        document.querySelectorAll('[data-groupe], tr input[type=checkbox]').forEach((el) => el.addEventListener('input', majTotaux));
        majTotaux();
    });
</script>
@endpush
