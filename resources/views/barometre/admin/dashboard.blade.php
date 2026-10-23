<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Résultats — Baromètre Yako Africa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <style>
        :root {
            --green-deep: #0E3B2E; --green-mid: #1B5E44; --green-soft: #E7EEE8;
            --gold: #C6971E; --cream: #FBF8F1; --ink: #1D2420; --ink-soft: #5B665F; --line: #D8DED6;
        }
        body { background: var(--cream); color: var(--ink); font-family: 'Inter', sans-serif; padding: 40px 0; }
        .survey-card { background: #fff; border: 1px solid var(--line); border-radius: 16px; box-shadow: 0 12px 32px -18px rgba(14,59,46,.35); padding: 32px; }
        .section-title { font-family: 'Fraunces', serif; font-weight: 600; color: var(--green-deep); }
        .kpi-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 18px; }
        .kpi-card .kpi-num { font-family: 'Fraunces', serif; font-size: 28px; font-weight: 600; color: var(--green-deep); }
        .kpi-card .kpi-title { font-size: 12.5px; font-weight: 600; margin-top: 8px; }
        .stat-bar-track { height: 8px; background: var(--green-soft); border-radius: 6px; overflow: hidden; }
        .stat-bar-fill { height: 100%; background: linear-gradient(90deg, var(--green-mid), var(--gold)); }
        .text-answer { background: var(--cream); border: 1px solid var(--line); border-radius: 8px; padding: 12px; font-size: 13.5px; margin-bottom: 8px; }
    </style>
</head>

<body>
    <div class="container" style="max-width: 900px;">
        <div class="survey-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="eyebrow text-uppercase small fw-bold" style="color: var(--gold);">Espace de contrôle</div>
                    <h1 class="section-title">Résultats du baromètre</h1>
                </div>
                <form method="POST" action="{{ route('barometre.admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Déconnexion</button>
                </form>
            </div>
            <p class="text-muted small" id="adminStatus">Chargement des réponses…</p>
            <div id="adminBody"></div>
        </div>
    </div>

    <script>
        const contentSteps = @json(collect($steps)->filter(fn($s) => isset($s['questions']))->values());
        const KPI_DEFS = @json($kpiDefs);
        const apiUrl = "{{ route('barometre.admin.api.responses') }}";
        const exportJsonUrl = "{{ route('barometre.admin.export.json') }}";

        let adminFilters = { q3: 'all', q2: 'all', q4: 'all' };
        let adminHeadcount = null;
        let allResults = [];

        async function loadResults() {
            try {
                const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Erreur de chargement');
                const data = await res.json();
                allResults = data.results || [];
                document.getElementById('adminStatus').textContent = '';
                renderAdminBody();
            } catch (err) {
                document.getElementById('adminStatus').textContent = "Erreur lors du chargement des données.";
            }
        }

        function computeStats(results) {
            const stats = {};
            contentSteps.forEach(step => {
                step.questions.forEach(q => {
                    if (q.type === 'radio') {
                        stats[q.id] = { label: q.label, options: {} };
                        q.options.forEach(o => stats[q.id].options[o] = 0);
                    }
                });
            });
            results.forEach(r => {
                Object.entries(r.answers || {}).forEach(([qid, val]) => {
                    if (stats[qid] && Object.prototype.hasOwnProperty.call(stats[qid].options, val)) {
                        stats[qid].options[val]++;
                    }
                });
            });
            return stats;
        }

        function computeKPI(results, def) {
            const answered = results.map(r => (r.answers || {})[def.id]).filter(v => v && String(v).trim());
            if (!answered.length) return { pct: null, n: 0 };
            const positiveCount = answered.filter(v => def.positive.includes(v)).length;
            return { pct: Math.round((positiveCount / answered.length) * 100), n: answered.length };
        }

        function applyAdminFilters(results) {
            return results.filter(r => {
                const a = r.answers || {};
                if (adminFilters.q3 !== 'all' && a.q3 !== adminFilters.q3) return false;
                if (adminFilters.q2 !== 'all' && a.q2 !== adminFilters.q2) return false;
                if (adminFilters.q4 !== 'all' && a.q4 !== adminFilters.q4) return false;
                return true;
            });
        }

        function renderAdminBody() {
            const generalQs = contentSteps.find(s => s.id === 'general').questions;
            const q3 = generalQs.find(q => q.id === 'q3');
            const q2 = generalQs.find(q => q.id === 'q2');
            const q4 = generalQs.find(q => q.id === 'q4');
            const filtered = applyAdminFilters(allResults);
            const stats = computeStats(filtered);
            const anyFilterActive = Object.values(adminFilters).some(v => v !== 'all');
            const body = document.getElementById('adminBody');

            const buildOpts = (q, current, allLabel) => [`<option value="all">${allLabel}</option>`]
                .concat(q.options.map(o => `<option value="${escapeAttr(o)}" ${current === o ? 'selected' : ''}>${escapeHtml(o)}</option>`))
                .join('');

            let html = `
              <div class="row g-2 mb-4">
                <div class="col-md-4">
                  <select class="form-select form-select-sm" id="filterQ3">${buildOpts(q3, adminFilters.q3, 'Toutes les directions')}</select>
                </div>
                <div class="col-md-4">
                  <select class="form-select form-select-sm" id="filterQ2">${buildOpts(q2, adminFilters.q2, 'Toutes les catégories')}</select>
                </div>
                <div class="col-md-4">
                  <select class="form-select form-select-sm" id="filterQ4">${buildOpts(q4, adminFilters.q4, 'Toute ancienneté')}</select>
                </div>
                ${anyFilterActive ? `<div class="col-12 text-end"><button class="btn btn-sm btn-link text-danger p-0" id="resetFiltersBtn">Réinitialiser les filtres</button></div>` : ''}
              </div>

              <div class="d-flex flex-wrap gap-2 mb-4">
                  <button class="btn btn-sm btn-light border" id="refreshBtn"><i class="bi bi-arrow-clockwise"></i> Actualiser</button>
                  <a class="btn btn-sm btn-light border" href="${exportJsonUrl}"><i class="bi bi-filetype-json"></i> JSON (toutes)</a>
                  <button class="btn btn-sm btn-light border" id="exportExcelBtn"><i class="bi bi-file-earmark-excel"></i> Excel (filtré)</button>
              </div>

              <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                  <div class="kpi-card text-center">
                      <div class="kpi-num">${filtered.length}</div>
                      <div class="kpi-title text-muted">Réponses filtrées</div>
                  </div>
                </div>
                <div class="col-6 col-md-4">
                  <div class="kpi-card text-center" style="background: var(--green-soft);">
                      <div class="kpi-num ${adminHeadcount ? '' : 'text-muted'}">${adminHeadcount ? Math.min(100, Math.round((filtered.length / adminHeadcount) * 100)) + '%' : '—'}</div>
                      <div class="kpi-title">Participation</div>
                      <input type="number" min="0" id="headcountInput" class="form-control form-control-sm mt-1 text-center mx-auto" style="max-width:80px;" value="${adminHeadcount || ''}" placeholder="Eff.">
                  </div>
                </div>
                ${KPI_DEFS.map(def => {
                    const k = computeKPI(filtered, def);
                    return `<div class="col-6 col-md-4">
                      <div class="kpi-card text-center">
                        <div class="kpi-num ${k.pct === null ? 'text-muted' : ''}">${k.pct === null ? 'n/d' : k.pct + '%'}</div>
                        <div class="kpi-title text-truncate">${escapeHtml(def.title)}</div>
                      </div>
                    </div>`;
                }).join('')}
              </div>`;

            if (filtered.length === 0) {
                html += `<p class="text-center text-muted py-4">Aucune réponse trouvée avec les filtres sélectionnés.</p>`;
            } else {
                contentSteps.forEach(step => {
                    html += `<h5 class="mt-4 border-bottom pb-2" style="font-family:'Fraunces', serif; color: var(--green-deep);">${escapeHtml(step.title)}</h5>`;
                    step.questions.forEach(q => {
                        if (q.type === 'radio') {
                            const s = stats[q.id];
                            if (!s) return;
                            const total = Object.values(s.options).reduce((a, b) => a + b, 0) || 1;
                            html += `<div class="mb-3"><p class="fw-bold small mb-1">${escapeHtml(s.label)}</p>`;
                            Object.entries(s.options).forEach(([opt, count]) => {
                                const pct = Math.round((count / total) * 100);
                                html += `
                                  <div class="d-flex align-items-center mb-1 small text-muted">
                                    <div style="width: 180px;" class="text-truncate">${escapeHtml(opt)}</div>
                                    <div class="flex-grow-1 mx-2"><div class="stat-bar-track"><div class="stat-bar-fill" style="width:${pct}%"></div></div></div>
                                    <div style="width: 70px;" class="text-end fw-bold">${count} (${pct}%)</div>
                                  </div>`;
                            });
                            html += `</div>`;
                        } else {
                            const answers = filtered.map(r => (r.answers || {})[q.id]).filter(v => v && String(v).trim());
                            html += `<div class="mb-3"><p class="fw-bold small mb-1">${escapeHtml(q.label)} <span class="badge bg-secondary">${answers.length}</span></p>`;
                            html += answers.length
                                ? `<div class="text-answers">${answers.map(a => `<div class="text-answer">${escapeHtml(a)}</div>`).join('')}</div>`
                                : `<p class="text-muted small">Aucun commentaire.</p>`;
                            html += `</div>`;
                        }
                    });
                });
            }

            body.innerHTML = html;

            document.getElementById('filterQ3').onchange = e => { adminFilters.q3 = e.target.value; renderAdminBody(); };
            document.getElementById('filterQ2').onchange = e => { adminFilters.q2 = e.target.value; renderAdminBody(); };
            document.getElementById('filterQ4').onchange = e => { adminFilters.q4 = e.target.value; renderAdminBody(); };
            const resetBtn = document.getElementById('resetFiltersBtn');
            if (resetBtn) resetBtn.onclick = () => { adminFilters = { q3: 'all', q2: 'all', q4: 'all' }; renderAdminBody(); };
            document.getElementById('headcountInput').onchange = e => {
                const v = parseInt(e.target.value, 10);
                adminHeadcount = (v > 0) ? v : null;
                renderAdminBody();
            };
            document.getElementById('refreshBtn').onclick = loadResults;
            document.getElementById('exportExcelBtn').onclick = () => exportResponsesExcel(filtered, anyFilterActive);
        }

        function exportResponsesExcel(results, filtered) {
            if (typeof XLSX === 'undefined') { alert("Erreur de chargement de l'export Excel."); return; }
            const allQuestions = contentSteps.flatMap(s => s.questions);
            const header = ['ID', 'Date d’envoi', ...allQuestions.map(q => q.label)];
            const rows = results.map(r => {
                const d = new Date(r.submitted_at);
                return [r.id, isNaN(d) ? '' : d.toLocaleString('fr-FR'), ...allQuestions.map(q => (r.answers || {})[q.id] || '')];
            });
            const wsData = XLSX.utils.aoa_to_sheet([header, ...rows]);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, wsData, 'Réponses');
            XLSX.writeFile(wb, filtered ? 'barometre-yako-reponses-filtrees.xlsx' : 'barometre-yako-toutes-les-reponses.xlsx');
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        }
        function escapeAttr(str) { return escapeHtml(str); }

        loadResults();
    </script>
</body>

</html>
