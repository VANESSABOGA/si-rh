<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Baromètre Social 2026 — Yako Africa RH</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --green-deep: #0E3B2E; --green-mid: #1B5E44; --green-soft: #E7EEE8;
            --gold: #C6971E; --gold-soft: #F3E6C4; --cream: #FBF8F1;
            --ink: #1D2420; --ink-soft: #5B665F; --line: #D8DED6; --white: #FFFFFF;
            --danger: #B3492A; --radius: 16px; --shadow: 0 12px 32px -18px rgba(14, 59, 46, 0.35);
        }
        body { background-color: var(--cream); color: var(--ink); font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; min-height: 100vh; padding-top: 100px; }
        .navbar { background-color: var(--green-deep) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand img { max-height: 40px; }
        .step-counter { font-family: 'Space Mono', monospace; font-size: 12px; color: var(--ink-soft); background: var(--white); border: 1px solid var(--line); padding: 6px 14px; border-radius: 20px; }
        .progress-track { height: 5px; background: var(--line); border-radius: 4px; overflow: hidden; margin-bottom: 35px; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, var(--green-mid), var(--gold)); border-radius: 4px; transition: width .45s cubic-bezier(.65, 0, .35, 1); width: 0%; }
        .survey-card { background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow); padding: 40px 35px; animation: rise .4s cubic-bezier(.2, .7, .3, 1); }
        @keyframes rise { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .eyebrow { font-family: 'Space Mono', monospace; font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--gold); font-weight: 700; margin-bottom: 10px; }
        .section-title { font-family: 'Fraunces', serif; font-weight: 600; color: var(--green-deep); margin-bottom: 8px; }
        .section-desc { color: var(--ink-soft); font-size: 15px; line-height: 1.6; margin-bottom: 30px; }
        .q { margin-bottom: 30px; }
        .q:last-child { margin-bottom: 0; }
        .q-label { font-weight: 600; font-size: 15.5px; color: var(--ink); margin-bottom: 4px; line-height: 1.4; }
        .q-required { color: var(--danger); margin-left: 3px; }
        .q-hint { font-size: 13px; color: var(--ink-soft); margin-bottom: 14px; line-height: 1.5; }
        .opt-grid { display: flex; flex-direction: column; gap: 10px; }
        .opt { position: relative; border: 1.5px solid var(--line); border-radius: 10px; padding: 14px 14px 14px 46px; cursor: pointer; font-size: 14.5px; color: var(--ink); transition: all .2s ease; background: var(--white); }
        .opt:hover { border-color: var(--green-mid); background-color: rgba(27,94,68,0.02); }
        .opt input { position: absolute; opacity: 0; }
        .opt .dot { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; border-radius: 50%; border: 1.5px solid var(--line); background: var(--white); transition: all .15s; }
        .opt .dot::after { content: ''; position: absolute; inset: 3px; border-radius: 50%; background: var(--green-mid); transform: scale(0); transition: transform .15s; }
        .opt input:checked ~ .dot { border-color: var(--green-mid); }
        .opt input:checked ~ .dot::after { transform: scale(1); }
        .opt.checked { border-color: var(--green-mid); background: var(--green-soft); font-weight: 500; }
        textarea { width: 100%; min-height: 110px; resize: vertical; border: 1.5px solid var(--line); border-radius: 10px; padding: 14px; font-family: 'Inter', sans-serif; font-size: 14.5px; color: var(--ink); background: var(--white); }
        textarea:focus { outline: none; border-color: var(--green-mid); box-shadow: 0 0 0 3px rgba(27,94,68,0.1); }
        .error-msg { font-size: 13px; color: var(--danger); margin-top: 8px; display: none; }
        .q.invalid .error-msg { display: block; }
        .q.invalid .opt { border-color: var(--danger); }
        .q.invalid textarea { border-color: var(--danger); }
        .btn-custom-primary { background-color: var(--green-deep); color: var(--gold-soft); font-weight: 600; padding: 12px 28px; border-radius: 10px; border: none; transition: all 0.2s ease; }
        .btn-custom-primary:hover:not(:disabled) { background-color: var(--green-mid); color: var(--white); }
        .btn-custom-primary:disabled { opacity: .7; }
        .btn-custom-ghost { background: transparent; color: var(--ink-soft); border: 1.5px solid var(--line); font-weight: 600; padding: 12px 28px; border-radius: 10px; transition: all 0.2s ease; }
        .btn-custom-ghost:hover:not(:disabled) { border-color: var(--ink-soft); color: var(--ink); }
        .notice-box { background: var(--green-soft); border: 1px solid rgba(14,59,46,0.15); border-radius: 10px; padding: 15px; font-size: 13.5px; color: var(--green-deep); line-height: 1.6; margin-bottom: 16px; }
        footer { margin-top: 40px; font-size: 12px; color: var(--ink-soft); }
        .admin-link { color: var(--ink-soft); text-decoration: underline; }
        .admin-link:hover { color: var(--green-mid); }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Yako Africa">
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <div class="ms-auto text-white d-flex align-items-center gap-3">
                    <div class="step-counter text-dark" id="stepCounter">Section 1 / 8</div>
                    <div class="vr bg-white"></div>
                    <div class="text-end text-white">
                        <div class="fw-bold" id="date"></div>
                        <div class="small" id="heure"></div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-5" style="max-width: 760px;">
        <div class="progress-track">
            <div class="progress-fill" id="progressFill"></div>
        </div>

        <main id="cardHost"></main>

        <footer class="text-center">
            <p>© {{ date('Y') }} Yako Africa - Plateforme RH — Réponses strictement confidentielles.<br>
            <a href="{{ route('barometre.admin.login') }}" class="admin-link">Accès administrateur</a></p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function afficherDateHeure() {
            const maintenant = new Date();
            const optionsDate = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
            const date = maintenant.toLocaleDateString('fr-FR', optionsDate);
            const heure = maintenant.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const dateElement = document.getElementById('date');
            const heureElement = document.getElementById('heure');
            if (dateElement) dateElement.innerHTML = date.charAt(0).toUpperCase() + date.slice(1);
            if (heureElement) heureElement.innerHTML = heure;
        }
        setInterval(afficherDateHeure, 1000);
        afficherDateHeure();

        /* ---------------------------------------------------------------
           QUESTIONS : injectées depuis la config PHP centralisée
           (config/barometre.php) — source unique partagée avec la
           validation côté serveur (BarometreController).
        --------------------------------------------------------------- */
        const steps = @json($steps);
        const submitUrl = "{{ route('barometre.submit') }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        const contentSteps = steps.filter(s => s.questions);
        const state = { current: 0, answers: {} };
        const host = document.getElementById('cardHost');
        const progressFill = document.getElementById('progressFill');
        const stepCounter = document.getElementById('stepCounter');

        function isQuestionVisible(q) {
            if (!q.dependsOn) return true;
            const targetValue = state.answers[q.dependsOn.qid];
            return q.dependsOn.values.includes(targetValue);
        }

        function updateChrome() {
            const idx = state.current;
            const pct = Math.min(100, Math.round((idx / (steps.length - 1)) * 100));
            if (progressFill) progressFill.style.width = pct + '%';
            const s = steps[idx];
            if (stepCounter) {
                if (s.type === 'thanks') {
                    stepCounter.textContent = 'Terminé';
                } else {
                    const cIdx = contentSteps.indexOf(s) + 1;
                    stepCounter.textContent = `Section ${cIdx} / ${contentSteps.length}`;
                }
            }
        }

        function optionMarkup(q, opt) {
            const checked = state.answers[q.id] === opt;
            return `
              <label class="opt ${checked ? 'checked' : ''}" data-qid="${q.id}" data-val="${escapeAttr(opt)}">
                <input type="radio" name="${q.id}" value="${escapeAttr(opt)}" ${checked ? 'checked' : ''}>
                <span class="dot"></span>
                ${escapeHtml(opt)}
              </label>`;
        }

        function questionMarkup(q) {
            const isVisible = isQuestionVisible(q);
            const reqStar = q.required ? '<span class="q-required">*</span>' : '';
            const hint = q.hint ? `<div class="q-hint">${escapeHtml(q.hint)}</div>` : '';
            let body = '';
            if (q.type === 'radio') {
                body = `<div class="opt-grid">${q.options.map(o => optionMarkup(q, o)).join('')}</div>`;
            } else {
                const val = state.answers[q.id] || '';
                body = `<textarea data-qid="${q.id}" placeholder="Votre réponse...">${escapeHtml(val)}</textarea>`;
            }
            return `
              <div class="q" id="wrap-${q.id}" data-required="${q.required}" style="display: ${isVisible ? 'block' : 'none'};">
                <div class="q-label">${escapeHtml(q.label)}${reqStar}</div>
                ${hint}
                ${body}
                <div class="error-msg"><i class="bi bi-exclamation-circle-fill me-1"></i> Cette question est obligatoire.</div>
              </div>`;
        }

        function renderThanks() {
            host.innerHTML = `
              <div class="survey-card text-center">
                <div class="text-success fs-1 mb-3">
                  <i class="bi bi-check-circle-fill" style="color: var(--green-deep)"></i>
                </div>
                <h1 class="section-title">Merci pour votre contribution !</h1>
                <p class="section-desc">Votre voix compte et participe directement à construire un cadre de travail plus épanouissant chez Yako Africa.</p>
              </div>`;
        }

        function evaluateDependencies(currentStep) {
            currentStep.questions.forEach(q => {
                const wrap = document.getElementById('wrap-' + q.id);
                if (wrap) {
                    if (isQuestionVisible(q)) {
                        wrap.style.display = 'block';
                    } else {
                        wrap.style.display = 'none';
                        delete state.answers[q.id];
                        wrap.classList.remove('invalid');
                    }
                }
            });
        }

        function renderQuestionStep(step) {
            host.innerHTML = `
              <div class="survey-card">
                <div class="eyebrow">${escapeHtml(step.eyebrow)}</div>
                <h1 class="section-title">${escapeHtml(step.title)}</h1>
                ${step.desc ? `<p class="section-desc">${escapeHtml(step.desc)}</p>` : ''}
                <div id="qList">${step.questions.map(questionMarkup).join('')}</div>
                <div class="d-flex justify-content-between align-items-center mt-5">
                  <button class="btn-custom-ghost" id="backBtn" ${state.current === 0 ? 'disabled' : ''}>Retour</button>
                  <button class="btn-custom-primary" id="nextBtn">${state.current === steps.length - 2 ? 'Envoyer mes réponses' : 'Suivant'}</button>
                </div>
              </div>`;

            host.querySelectorAll('.opt').forEach(el => {
                el.addEventListener('click', () => {
                    const qid = el.getAttribute('data-qid');
                    const val = el.getAttribute('data-val');
                    state.answers[qid] = val;
                    host.querySelectorAll(`.opt[data-qid="${qid}"]`).forEach(o => o.classList.remove('checked'));
                    el.classList.add('checked');
                    document.getElementById('wrap-' + qid).classList.remove('invalid');
                    evaluateDependencies(step);
                });
            });
            host.querySelectorAll('textarea').forEach(el => {
                el.addEventListener('input', () => {
                    const qid = el.getAttribute('data-qid');
                    state.answers[qid] = el.value;
                    if (el.value.trim()) document.getElementById('wrap-' + qid).classList.remove('invalid');
                });
            });

            document.getElementById('backBtn').onclick = () => goTo(state.current - 1);
            document.getElementById('nextBtn').onclick = async () => {
                if (!validateStep(step)) return;
                const isLastQuestionStep = state.current === steps.length - 2;
                if (isLastQuestionStep) {
                    const ok = await submitResponses();
                    if (!ok) return;
                }
                goTo(state.current + 1);
            };
        }

        function validateStep(step) {
            let ok = true;
            let firstInvalid = null;
            step.questions.forEach(q => {
                if (!isQuestionVisible(q) || !q.required) return;
                const val = state.answers[q.id];
                const wrap = document.getElementById('wrap-' + q.id);
                const missing = !val || !String(val).trim();
                wrap.classList.toggle('invalid', missing);
                if (missing) { ok = false; if (!firstInvalid) firstInvalid = wrap; }
            });
            if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return ok;
        }

        function goTo(idx) {
            state.current = idx;
            renderSurveyStep();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function renderSurveyStep() {
            const step = steps[state.current];
            updateChrome();
            if (step.type === 'thanks') renderThanks();
            else renderQuestionStep(step);
        }

        /* ---------------------------------------------------------------
           SOUMISSION : envoi serveur (validation dupliquée côté Laravel),
           plus aucun stockage client (localStorage / window.storage retirés).
        --------------------------------------------------------------- */
        async function submitResponses() {
            const nextBtn = document.getElementById('nextBtn');
            const originalLabel = nextBtn.textContent;
            nextBtn.disabled = true;
            nextBtn.textContent = 'Envoi en cours…';

            try {
                const response = await fetch(submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ answers: state.answers }),
                });

                if (response.status === 422) {
                    const data = await response.json();
                    highlightServerErrors(data.errors || {});
                    nextBtn.disabled = false;
                    nextBtn.textContent = originalLabel;
                    alert("Certaines réponses obligatoires sont manquantes ou invalides.");
                    return false;
                }

                if (!response.ok) throw new Error('Erreur serveur');

                return true;
            } catch (err) {
                nextBtn.disabled = false;
                nextBtn.textContent = originalLabel;
                alert("Une erreur est survenue lors de l'envoi de vos réponses. Réessayez.");
                return false;
            }
        }

        function highlightServerErrors(errors) {
            Object.keys(errors).forEach(qid => {
                const wrap = document.getElementById('wrap-' + qid);
                if (wrap) wrap.classList.add('invalid');
            });
        }

        renderSurveyStep();

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        }
        function escapeAttr(str) { return escapeHtml(str); }
    </script>
</body>

</html>
