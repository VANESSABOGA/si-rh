@extends('layouts.main')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/fullcalendar/css/main.min.css') }}">
@endpush

@section('content')
    @php
        $nomAgent = fn ($a) => $a ? mb_strtoupper($a->nom) . ' ' . $a->prenom : '—';
        $initiales = fn ($a) => $a ? mb_strtoupper(mb_substr($a->prenom ?? '', 0, 1) . mb_substr($a->nom ?? '', 0, 1)) : '?';
        $jours = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', ' '), '0'), ',');
        $couleurs = $types->pluck('couleur', 'id');
    @endphp

    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        .cal-hero {
            border-radius: var(--rh-radius); padding: 1.4rem 1.75rem; color: #fff;
            background: var(--rh-primary); border-bottom: 4px solid var(--rh-gold);
            margin-bottom: 1.25rem;
        }
        .cal-hero h1 { color: #fff; font-size: 1.25rem; font-weight: 700; margin: 0 0 .3rem; }
        .cal-hero p { margin: 0; color: rgba(255, 255, 255, .82); font-size: .85rem; }

        .cal-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
        .cal-kpi {
            background: #fff; border: 1px solid var(--rh-border); border-radius: var(--rh-radius);
            padding: 1rem 1.2rem; display: flex; align-items: center; gap: .85rem; text-decoration: none;
        }
        .cal-kpi-icone { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .cal-kpi-valeur { font-size: 1.4rem; font-weight: 800; color: var(--rh-primary); line-height: 1.1; }
        .cal-kpi-libelle { font-size: .72rem; color: var(--rh-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }

        .cal-carte { background: #fff; border: 1px solid var(--rh-border); border-radius: var(--rh-radius); margin-bottom: 1.25rem; }
        .cal-carte-entete {
            padding: .9rem 1.2rem; border-bottom: 1px solid var(--rh-border);
            display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap;
        }
        .cal-carte-entete h6 { margin: 0; color: var(--rh-primary); font-weight: 700; font-size: .9rem; display: flex; align-items: center; gap: .45rem; }
        .cal-carte-entete h6 i { color: var(--rh-gold); font-size: 1.1rem; }
        .cal-carte-corps { padding: 1rem 1.2rem; }

        .cal-absent { display: flex; align-items: center; gap: .75rem; padding: .65rem 0; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: inherit; }
        .cal-absent:last-child { border-bottom: 0; }
        .cal-absent:hover .cal-absent-nom { text-decoration: underline; }
        .cal-avatar {
            width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0; object-fit: cover;
            display: flex; align-items: center; justify-content: center;
            background: var(--rh-primary-light); color: var(--rh-primary); font-weight: 700; font-size: .8rem;
        }
        .cal-absent-nom { font-weight: 600; font-size: .86rem; color: #1e293b; }
        .cal-absent-detail { font-size: .75rem; color: var(--rh-muted); }
        .cal-pastille { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: .3rem; vertical-align: middle; }
        .cal-retour { font-size: .75rem; text-align: right; white-space: nowrap; color: var(--rh-muted); }
        .cal-retour strong { display: block; color: #1e293b; font-size: .82rem; }

        .cal-filtres .form-select { font-size: .82rem; border-color: var(--rh-border); border-radius: 8px; width: auto; min-width: 190px; max-width: 280px; }
        .cal-legende { display: flex; flex-wrap: wrap; gap: .4rem 1rem; font-size: .76rem; color: var(--rh-muted); }
        .cal-legende-attente { display: inline-block; width: 14px; height: 9px; border: 1.5px dashed #64748b; border-radius: 2px; margin-right: .3rem; vertical-align: middle; }

        /* FullCalendar */
        #calendrier { --fc-border-color: #eef1f4; --fc-today-bg-color: rgba(249, 178, 51, .10); font-size: .82rem; }
        #calendrier .fc-toolbar-title { font-size: 1.05rem; font-weight: 700; color: var(--rh-primary); text-transform: capitalize; }
        #calendrier .fc-button { background: #fff; color: #334155; border: 1px solid var(--rh-border); font-size: .8rem; text-transform: none; box-shadow: none; }
        #calendrier .fc-button:hover { background: #f8fafc; color: #0f172a; }
        #calendrier .fc-button-primary:not(:disabled).fc-button-active,
        #calendrier .fc-button-primary:not(:disabled):active { background: var(--rh-primary); border-color: var(--rh-primary); color: #fff; }
        #calendrier .fc-col-header-cell-cushion { color: var(--rh-muted); font-weight: 600; text-transform: capitalize; text-decoration: none; }
        #calendrier .fc-daygrid-day-number { color: #334155; text-decoration: none; }
        #calendrier .fc-event { cursor: pointer; border-radius: 4px; padding: 0 3px; }
        #calendrier .conge-en-cours { border-style: dashed !important; border-width: 1.5px !important; }
        #calendrier .fc-list-event-title a { color: #1e293b; text-decoration: none; }
        #calendrier .fc-day-sun { background: #fafbfc; }

        .cal-info-bulle {
            position: fixed; z-index: 1080; max-width: 280px; pointer-events: none;
            background: #0f172a; color: #fff; border-radius: 8px; padding: .6rem .75rem; font-size: .76rem; line-height: 1.45;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .25); display: none;
        }
        .cal-info-bulle strong { font-size: .82rem; }
    </style>

    <div class="page-content">

        <div class="cal-hero">
            <h1><i class="bx bx-calendar me-1"></i> Calendrier des congés</h1>
            <p>Qui est absent aujourd'hui, les départs et retours à venir, et le planning des congés validés.</p>
        </div>

        {{-- INDICATEURS --}}
        <div class="cal-kpis">
            <div class="cal-kpi">
                <div class="cal-kpi-icone" style="background: rgba(15,118,110,.1); color: #0f766e;"><i class="bx bx-user-x"></i></div>
                <div><div class="cal-kpi-valeur">{{ $kpis['absents'] }}</div><div class="cal-kpi-libelle">En congé aujourd'hui</div></div>
            </div>
            <div class="cal-kpi">
                <div class="cal-kpi-icone" style="background: rgba(37,99,235,.08); color: #2563eb;"><i class="bx bx-log-out"></i></div>
                <div><div class="cal-kpi-valeur">{{ $kpis['departs'] }}</div><div class="cal-kpi-libelle">Départs sous 7 jours</div></div>
            </div>
            <div class="cal-kpi">
                <div class="cal-kpi-icone" style="background: rgba(25,135,84,.1); color: #198754;"><i class="bx bx-log-in"></i></div>
                <div><div class="cal-kpi-valeur">{{ $kpis['retours'] }}</div><div class="cal-kpi-libelle">Retours sous 7 jours</div></div>
            </div>
            <a class="cal-kpi" href="{{ route('admin.conges.index', ['statut' => 'VALIDEE_N1']) }}">
                <div class="cal-kpi-icone" style="background: rgba(245,158,11,.12); color: #b45309;"><i class="bx bx-time-five"></i></div>
                <div><div class="cal-kpi-valeur">{{ $kpis['a_valider'] }}</div><div class="cal-kpi-libelle">À valider par les RH</div></div>
            </a>
        </div>

        <div class="row g-3">
            {{-- EN CONGÉ AUJOURD'HUI --}}
            <div class="col-xl-6">
                <div class="cal-carte h-100 mb-0">
                    <div class="cal-carte-entete">
                        <h6><i class="bx bx-user-x"></i> En congé aujourd'hui
                            <span class="text-muted fw-normal" style="font-size:.78rem;">— {{ today()->translatedFormat('l d F Y') }}</span></h6>
                    </div>
                    <div class="cal-carte-corps" style="max-height: 340px; overflow-y: auto;">
                        @forelse ($absents as $d)
                            <a class="cal-absent" href="{{ route('admin.conges.show', $d->id) }}">
                                @if ($d->agent?->photo)
                                    <img class="cal-avatar" src="{{ asset('storage/' . $d->agent->photo) }}" alt="">
                                @else
                                    <span class="cal-avatar">{{ $initiales($d->agent) }}</span>
                                @endif
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="cal-absent-nom text-truncate">{{ $nomAgent($d->agent) }}</div>
                                    <div class="cal-absent-detail text-truncate">
                                        <span class="cal-pastille" style="background: {{ $couleurs[$d->type_conge_id] ?? '#475569' }}"></span>{{ $d->typeConge?->libelle }}
                                        · {{ $d->agent?->affectationActuelle?->direction?->libelle ?? 'Direction non renseignée' }}
                                    </div>
                                </div>
                                <div class="cal-retour">
                                    Jusqu'au {{ $d->date_fin->format('d/m') }}
                                    <strong>Reprise {{ $d->date_reprise?->translatedFormat('D d/m') }}</strong>
                                </div>
                            </a>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="bx bx-check-circle fs-2 d-block mb-1"></i>
                                Personne n'est en congé validé aujourd'hui.
                            </div>
                        @endforelse

                        @if ($enValidationAujourdhui > 0)
                            <div class="small text-muted mt-2 pt-2 border-top">
                                <i class="bx bx-info-circle"></i>
                                {{ $enValidationAujourdhui }} autre(s) demande(s) couvrant aujourd'hui sont en cours de validation.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- DÉPARTS À VENIR --}}
            <div class="col-xl-6">
                <div class="cal-carte h-100 mb-0">
                    <div class="cal-carte-entete">
                        <h6><i class="bx bx-log-out"></i> Départs dans les 7 prochains jours</h6>
                    </div>
                    <div class="cal-carte-corps" style="max-height: 340px; overflow-y: auto;">
                        @forelse ($departs as $d)
                            <a class="cal-absent" href="{{ route('admin.conges.show', $d->id) }}">
                                <span class="cal-avatar">{{ $initiales($d->agent) }}</span>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="cal-absent-nom text-truncate">{{ $nomAgent($d->agent) }}</div>
                                    <div class="cal-absent-detail text-truncate">
                                        <span class="cal-pastille" style="background: {{ $couleurs[$d->type_conge_id] ?? '#475569' }}"></span>{{ $d->typeConge?->libelle }}
                                        · {{ $jours($d->nb_jours) }} j
                                    </div>
                                </div>
                                <div class="cal-retour">
                                    Du {{ $d->date_debut->translatedFormat('D d/m') }}
                                    <strong>au {{ $d->date_fin->translatedFormat('D d/m') }}</strong>
                                </div>
                            </a>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="bx bx-calendar-check fs-2 d-block mb-1"></i>
                                Aucun départ en congé prévu cette semaine.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- CALENDRIER --}}
        <div class="cal-carte mt-3">
            <div class="cal-carte-entete">
                <h6><i class="bx bx-calendar"></i> Planning</h6>
                <div class="cal-filtres d-flex flex-wrap align-items-center gap-2">
                    <select id="filtre-direction" class="form-select form-select-sm">
                        <option value="">Toutes les directions</option>
                        @foreach ($directions as $direction)
                            <option value="{{ $direction->id }}">{{ $direction->libelle }}</option>
                        @endforeach
                    </select>
                    <select id="filtre-type" class="form-select form-select-sm">
                        <option value="">Tous les types de congé</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}">{{ $type->libelle }}</option>
                        @endforeach
                    </select>
                    <div class="form-check form-switch mb-0 ms-1">
                        <input class="form-check-input" type="checkbox" id="filtre-en-cours">
                        <label class="form-check-label small" for="filtre-en-cours">Inclure les demandes en cours de validation</label>
                    </div>
                </div>
            </div>
            <div class="cal-carte-corps">
                <div class="cal-legende mb-3">
                    @foreach ($types as $type)
                        <span><span class="cal-pastille" style="background: {{ $type->couleur }}"></span>{{ $type->libelle }}</span>
                    @endforeach
                    <span><span class="cal-legende-attente"></span>En cours de validation</span>
                </div>
                <div id="calendrier"></div>
            </div>
        </div>
    </div>

    <div id="cal-info-bulle" class="cal-info-bulle"></div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/fullcalendar/js/main.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filtreDirection = document.getElementById('filtre-direction');
            const filtreType      = document.getElementById('filtre-type');
            const filtreEnCours   = document.getElementById('filtre-en-cours');
            const bulle           = document.getElementById('cal-info-bulle');

            const echapper = (t) => String(t ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            const calendrier = new FullCalendar.Calendar(document.getElementById('calendrier'), {
                locale: {
                    code: 'fr',
                    week: { dow: 1, doy: 4 },
                    buttonText: { prev: 'Précédent', next: 'Suivant', today: "Aujourd'hui", month: 'Mois', week: 'Semaine', list: 'Liste' },
                    allDayText: 'Toute la journée',
                    moreLinkText: (n) => '+ ' + n + ' autre(s)',
                    noEventsText: 'Aucun congé sur cette période',
                },
                initialView: 'dayGridMonth',
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,dayGridWeek,listWeek' },
                height: 'auto',
                dayMaxEvents: 4,
                displayEventTime: false,
                eventDisplay: 'block',
                events: function (info, succes, echec) {
                    const params = new URLSearchParams({
                        start: info.startStr.substring(0, 10),
                        end: info.endStr.substring(0, 10),
                    });
                    if (filtreDirection.value) params.set('direction_id', filtreDirection.value);
                    if (filtreType.value) params.set('type_conge_id', filtreType.value);
                    if (filtreEnCours.checked) params.set('en_cours', '1');

                    fetch(@json(route('admin.conges.calendrier.evenements')) + '?' + params, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin',
                    })
                        .then((r) => r.ok ? r.json() : Promise.reject(r))
                        .then(succes)
                        .catch(echec);
                },
                eventMouseEnter: function (info) {
                    const p = info.event.extendedProps;
                    bulle.innerHTML =
                        '<strong>' + echapper(info.event.title) + '</strong>' + (p.matricule ? ' · ' + echapper(p.matricule) : '') + '<br>' +
                        echapper(p.type) + ' — ' + echapper(p.jours) + ' j<br>' +
                        'Du ' + echapper(p.du) + ' au ' + echapper(p.au) + (p.reprise ? '<br>Reprise le ' + echapper(p.reprise) : '') + '<br>' +
                        (p.direction ? echapper(p.direction) + '<br>' : '') +
                        '<em>' + echapper(p.statut) + '</em>';
                    bulle.style.display = 'block';
                },
                eventMouseLeave: function () { bulle.style.display = 'none'; },
            });

            document.addEventListener('mousemove', function (e) {
                if (bulle.style.display !== 'block') return;
                const x = Math.min(e.clientX + 14, window.innerWidth - bulle.offsetWidth - 10);
                const y = Math.min(e.clientY + 14, window.innerHeight - bulle.offsetHeight - 10);
                bulle.style.left = x + 'px';
                bulle.style.top = y + 'px';
            });

            [filtreDirection, filtreType, filtreEnCours].forEach((el) => el.addEventListener('change', () => calendrier.refetchEvents()));

            calendrier.render();
        });
    </script>
@endpush
