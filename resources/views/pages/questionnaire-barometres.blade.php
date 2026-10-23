<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Baromètre Social 2026 — Yako Africa RH</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- Google Fonts & Bootstrap -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Librairie Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <style>
        :root {
            --green-deep: #0E3B2E;
            --green-mid: #1B5E44;
            --green-soft: #E7EEE8;
            --gold: #C6971E;
            --gold-soft: #F3E6C4;
            --cream: #FBF8F1;
            --ink: #1D2420;
            --ink-soft: #5B665F;
            --line: #D8DED6;
            --white: #FFFFFF;
            --danger: #B3492A;
            --radius: 16px;
            --shadow: 0 12px 32px -18px rgba(14, 59, 46, 0.35);
        }

        body {
            background-color: var(--cream);
            color: var(--ink);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            padding-top: 100px;
        }

        /* Navbar & Top Elements */
        .navbar {
            background-color: var(--green-deep) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand img {
            max-height: 40px;
        }
        .step-counter {
            font-family: 'Space Mono', monospace;
            font-size: 12px;
            color: var(--ink-soft);
            background: var(--white);
            border: 1px solid var(--line);
            padding: 6px 14px;
            border-radius: 20px;
        }

        /* Progress Bar */
        .progress-track {
            height: 5px;
            background: var(--line);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 35px;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--green-mid), var(--gold));
            border-radius: 4px;
            transition: width .45s cubic-bezier(.65, 0, .35, 1);
            width: 0%;
        }

        /* Questionnaire & Cards */
        .survey-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 40px 35px;
            animation: rise .4s cubic-bezier(.2, .7, .3, 1);
        }
        @keyframes rise { 
            from { opacity: 0; transform: translateY(15px); } 
            to { opacity: 1; transform: translateY(0); } 
        }

        .eyebrow {
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: 700;
            margin-bottom: 10px;
        }
        .section-title {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            size: 28px;
            color: var(--green-deep);
            margin-bottom: 8px;
        }
        .section-desc {
            color: var(--ink-soft);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* Questions Layout */
        .q { margin-bottom: 30px; }
        .q:last-child { margin-bottom: 0; }
        .q-label {
            font-weight: 600;
            font-size: 15.5px;
            color: var(--ink);
            margin-bottom: 4px;
            line-height: 1.4;
        }
        .q-required { color: var(--danger); margin-left: 3px; }
        .q-hint { font-size: 13px; color: var(--ink-soft); margin-bottom: 14px; line-height: 1.5; }

        /* Options inputs Customization */
        .opt-grid { display: flex; flex-direction: column; gap: 10px; }
        .opt {
            position: relative;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            padding: 14px 14px 14px 46px;
            cursor: pointer;
            font-size: 14.5px;
            color: var(--ink);
            transition: all .2s ease;
            background: var(--white);
        }
        .opt:hover { border-color: var(--green-mid); background-color: rgba(27,94,68,0.02); }
        .opt input { position: absolute; opacity: 0; }
        .opt .dot {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            width: 18px; height: 18px; border-radius: 50%; border: 1.5px solid var(--line);
            background: var(--white);
            transition: all .15s;
        }
        .opt .dot::after {
            content: ''; position: absolute; inset: 3px; border-radius: 50%;
            background: var(--green-mid); transform: scale(0); transition: transform .15s;
        }
        .opt input:checked ~ .dot { border-color: var(--green-mid); }
        .opt input:checked ~ .dot::after { transform: scale(1); }
        .opt.checked { border-color: var(--green-mid); background: var(--green-soft); font-weight: 500; }

        textarea {
            width: 100%; min-height: 110px; resize: vertical;
            border: 1.5px solid var(--line); border-radius: 10px; padding: 14px;
            font-family: 'Inter', sans-serif; font-size: 14.5px; color: var(--ink);
            background: var(--white);
        }
        textarea:focus { outline: none; border-color: var(--green-mid); box-shadow: 0 0 0 3px rgba(27,94,68,0.1); }

        /* Erreurs de validation */
        .error-msg { font-size: 13px; color: var(--danger); margin-top: 8px; display: none; }
        .q.invalid .error-msg { display: block; }
        .q.invalid .opt { border-color: var(--danger); }
        .q.invalid textarea { border-color: var(--danger); }

        /* Boutons personnalisés */
        .btn-custom-primary {
            background-color: var(--green-deep);
            color: var(--gold-soft);
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 10px;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-custom-primary:hover {
            background-color: var(--green-mid);
            color: var(--white);
        }
        .btn-custom-ghost {
            background: transparent;
            color: var(--ink-soft);
            border: 1.5px solid var(--line);
            font-weight: 600;
            padding: 12px 28px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }
        .btn-custom-ghost:hover:not(:disabled) {
            border-color: var(--ink-soft);
            color: var(--ink);
        }

        /* Intro Info Blocks */
        .seal {
            width: 80px; height: 80px; border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, var(--gold-soft), var(--gold) 70%);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px -8px rgba(198,151,30,0.55);
        }
        .notice-box {
            background: var(--green-soft); border: 1px solid rgba(14,59,46,0.15);
            border-radius: 10px; padding: 15px; font-size: 13.5px; color: var(--green-deep);
            line-height: 1.6; margin-bottom: 16px;
        }

        /* Admin Styles */
        .kpi-card { background: var(--white); border: 1px solid var(--line); border-radius: 12px; padding: 18px; }
        .kpi-card .kpi-num { font-family: 'Fraunces', serif; font-size: 28px; font-weight: 600; color: var(--green-deep); }
        .kpi-card .kpi-title { font-size: 12.5px; font-weight: 600; margin-top: 8px; }
        .stat-bar-track { height: 8px; background: var(--green-soft); border-radius: 6px; overflow: hidden; }
        .stat-bar-fill { height: 100%; background: linear-gradient(90deg, var(--green-mid), var(--gold)); }
        .text-answer { background: var(--cream); border: 1px solid var(--line); border-radius: 8px; padding: 12px; font-size: 13.5px; margin-bottom: 8px; }

        footer {
            margin-top: 40px;
            font-size: 12px;
            color: var(--ink-soft);
        }
        .admin-link { color: var(--ink-soft); text-decoration: underline; }
        .admin-link:hover { color: var(--green-mid); }
    </style>
</head>

<body>

    <!-- Barre de Navigation de votre Template Global -->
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

    <!-- Conteneur Principal -->
    <div class="container my-5" style="max-width: 760px;">
        
        <!-- Jauge de progression -->
        <div class="progress-track">
            <div class="progress-fill" id="progressFill"></div>
        </div>

        <!-- Point d'injection des étapes (Questions, Merci, Admin) -->
        <main id="cardHost"></main>

        <!-- Footer -->
        <footer class="text-center">
            <p>© {{ date('Y') }} Yako Africa - Plateforme RH — Réponses strictement confidentielles.<br>
            <a href="#admin" class="admin-link">Accès administrateur</a></p>
        </footer>
    </div>

    <!-- Scripts de traitement -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* ---------------------------------------------------------------
           DATE & HEURE DYNAMIQUES
        --------------------------------------------------------------- */
        function afficherDateHeure() {
            const maintenant = new Date();
            const optionsDate = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
            const date = maintenant.toLocaleDateString('fr-FR', optionsDate);
            const heure = maintenant.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

            const dateElement = document.getElementById('date');
            const heureElement = document.getElementById('heure');
            
            if(dateElement) dateElement.innerHTML = date.charAt(0).toUpperCase() + date.slice(1);
            if(heureElement) heureElement.innerHTML = heure;
        }
        setInterval(afficherDateHeure, 1000);
        afficherDateHeure();

        /* ---------------------------------------------------------------
           CONFIGURATION ADMIN & ETAPES DU QUESTIONNAIRE
        --------------------------------------------------------------- */
        const ADMIN_PASSWORD = 'Yako2026!';

        const steps = [
          {
            id:'general', eyebrow:'I. Informations générales', title:'Quelques informations sur vous',
            desc:"Ces données restent anonymes et servent uniquement à analyser les résultats par catégorie.",
            questions:[
              { id:'q1', label:"Quelle est votre tranche d'âge ?", required:false, type:'radio', options:['20 - 29 ans','30 - 39 ans','40 - 49 ans','50 ans et +'] },
              { id:'q2', label:'Votre catégorie socioprofessionnelle ?', required:true, type:'radio', options:['Stagiaire','Employé(e)','Agent de maitrise','Cadre','Cadre Hors Catégorie'] },
              { id:'q3', label:'Quelle est votre direction/département ?', required:true, type:'radio', options:['Direction Générale','Direction du Développement Commercial','Direction Technique et Actuariat','Direction Financière et Comptable',"Direction Système d'information",'Département Ressources Humaines','Département Moyens Généraux','Département Stratégie et Organisation'] },
              { id:'q4', label:'Depuis combien de temps travaillez-vous dans l’entreprise ?', required:true, type:'radio', hint:"Les réponses des collaborateurs ayant moins de 3 mois d'ancienneté ne sont pas incluses dans les statistiques, mais restent les bienvenues.", options:['3 mois et -','3 - 12 mois','1 - 3 ans','3 - 5 ans','5 ans et +'] },
            ]
          },
          {
            id:'ambiance', eyebrow:'II. Ambiance et relations de travail', title:'L’ambiance au quotidien',
            desc:'Parlons de votre équipe et de vos relations avec vos collègues.',
            questions:[
              { id:'q5', label:'Comment évaluez-vous l’ambiance générale au sein de votre équipe ?', required:true, type:'radio', options:['Très bonne','Bonne','Moyenne','Mauvaise'] },
              { id:'q6', label:'Vous sentez-vous respecté(e) et écouté(e) par vos collègues ?', required:true, type:'radio', options:['Toujours','Souvent','Parfois','Rarement'] },
              { id:'q7', label:'Comment qualifieriez-vous la collaboration entre les services ?', required:true, type:'radio', options:['Excellente','Bonne','Moyenne','Faible'] },
            ]
          },
          {
            id:'management', eyebrow:'III. Management et communication', title:'Management et communication',
            desc:'Votre expérience avec votre hiérarchie et la communication interne.',
            questions:[
              { id:'q8', label:'Votre supérieur hiérarchique communique-t-il clairement les attentes et objectifs ?', required:true, type:'radio', options:['Oui, tout à fait','Plutôt oui','Plutôt non','Pas du tout'] },
              { id:'q9', label:'Vous sentez-vous soutenu(e) et valorisé(e) par votre manager ?', required:true, type:'radio', options:['Toujours','Souvent','Parfois','Jamais'] },
              { id:'q_fb_reg', label:'Recevez-vous régulièrement un feedback de votre manager ?', required:true, type:'radio', options:['Jamais', 'Rarement', 'Souvent', 'Tout le temps'] },
              { id:'q_fb_mode', label:'Si oui, par quel mode ?', required:true, type:'radio', options:['En entretien', 'Par courriel', 'Par message instantané'], dependsOn: { qid: 'q_fb_reg', values: ['Souvent', 'Tout le temps', 'Rarement'] } },
              { id:'q_fb_help', label:'Diriez-vous que ce feedback vous aide concrètement à progresser dans votre poste ?', required:true, type:'radio', options:['Pas du tout', 'Un peu', 'Beaucoup', 'Totalement'], dependsOn: { qid: 'q_fb_reg', values: ['Souvent', 'Tout le temps'] } },
              { id:'q_fb_wish', label:'Souhaiteriez-vous recevoir un feedback plus régulier de votre manager ?', required:true, type:'radio', options:['Oui', 'Non', 'Sans avis'], dependsOn: { qid: 'q_fb_reg', values: ['Jamais', 'Rarement'] } },
              { id:'q10', label:'La communication interne (RH, direction, notes, réunions, etc.) est-elle claire et efficace ?', required:true, type:'radio', options:['Oui, très bonne','Assez claire','Peu claire','Pas du tout'] },
            ]
          },
          {
            id:'conditions', eyebrow:'IV. Conditions de travail', title:'Vos conditions de travail',
            desc:'Votre environnement et les moyens mis à votre disposition.',
            questions:[
              { id:'q11', label:'Êtes-vous satisfait(e) de votre environnement de travail (locaux, équipements, sécurité, etc.) ?', required:true, type:'radio', options:['Très satisfait(e)','Satisfait(e)','Peu satisfait(e)','Pas du tout satisfait(e)'] },
              { id:'q12', label:'Disposez-vous des moyens nécessaires pour bien accomplir vos missions ?', required:true, type:'radio', options:['Oui, toujours','La plupart du temps','Rarement','Jamais'] },
              { id:'q13', label:'Selon vous, qu’est-ce qui vous permettierait de mieux accomplir vos missions (temps, informations, données, documents, systèmes, etc.) ?', required:true, type:'text' },
            ]
          },
          {
            id:'motivation', eyebrow:'V. Motivation et reconnaissance', title:'Motivation et reconnaissance',
            desc:'',
            questions:[
              { id:'q14', label:'Vous sentez-vous motivé(e) à venir travailler chaque jour ?', required:true, type:'radio', options:['Oui, tout à fait','Plutôt oui','Plutôt non','Pas du tout'] },
              { id:'q15', label:'Pensez-vous que vos efforts et vos résultats sont reconnus à leur juste valeur ?', required:true, type:'radio', options:['Oui','Partiellement','Non'] },
            ]
          },
          {
            id:'equilibre', eyebrow:'VI. Équilibre vie professionnelle/personnelle', title:'Équilibre vie pro / vie perso',
            desc:'',
            questions:[
              { id:'q16', label:'Parvenez-vous à maintenir un bon équilibre entre votre vie professionnelle et personnelle ?', required:true, type:'radio', options:['Oui, très bien','Assez bien','Difficilement','Pas du tout'] },
              { id:'q17', label:'Votre charge de travail vous paraît-elle adaptée ?', required:true, type:'radio', options:['Oui','Moyennement','Non'] },
            ]
          },
          {
            id:'satisfaction', eyebrow:'VII. Satisfaction globale et suggestions', title:'Satisfaction globale',
            desc:'',
            questions:[
              { id:'q18', label:'Globalement, êtes-vous satisfait(e) de travailler au sein de cette entreprise ?', required:true, type:'radio', options:['Très satisfait(e)','Satisfait(e)','Peu satisfait(e)','Pas du tout satisfait(e)'] },
              { id:'q19', label:'À quel horizon vous projetez-vous en tant que salarié(e) au sein de Yako Africa ?', required:true, type:'radio', options:['moins de 6 mois','6 - 12 mois','1 - 3 ans','3 ans et +'] },
              { id:'q20', label:'Recommanderiez-vous cette entreprise à un proche comme un bon lieu de travail ?', required:true, type:'radio', options:['Oui, sans hésiter','Oui, probablement','Non, pas vraiment','Non, jamais'] },
            ]
          },
          {
            id:'suggestions', eyebrow:'VIII. Suggestions', title:'Vos suggestions',
            desc:'Vos derniers mots comptent : ils orientent directement nos priorités.',
            questions:[
              { id:'q21', label:'Selon vous, quels sont les 3 points forts de l’entreprise ?', required:true, type:'text' },
              { id:'q22', label:'Quels sont les axes d’amélioration prioritaires selon vous ?', required:true, type:'text' },
              { id:'q23', label:'Souhaitez-vous ajouter un commentaire ou une suggestion complémentaire ?', required:false, type:'text' },
            ]
          },
          { type:'thanks' },
        ];

        const contentSteps = steps.filter(s=>s.questions);
        const state = { current:0, answers:{} };
        const host = document.getElementById('cardHost');
        const progressFill = document.getElementById('progressFill');
        const stepCounter = document.getElementById('stepCounter');
        const progressTrack = document.querySelector('.progress-track');

        function isQuestionVisible(q){
          if (!q.dependsOn) return true;
          const targetValue = state.answers[q.dependsOn.qid];
          return q.dependsOn.values.includes(targetValue);
        }

        function updateChrome(){
          const idx = state.current;
          const pct = Math.min(100, Math.round((idx/(steps.length-1))*100));
          if(progressFill) progressFill.style.width = pct + '%';
          const s = steps[idx];
          if(stepCounter) {
              if(s.type==='thanks'){ stepCounter.textContent = 'Terminé'; }
              else{
                const cIdx = contentSteps.indexOf(s) + 1;
                stepCounter.textContent = `Section ${cIdx} / ${contentSteps.length}`;
              }
          }
        }

        function optionMarkup(q, opt){
          const checked = state.answers[q.id] === opt;
          return `
            <label class="opt ${checked?'checked':''}" data-qid="${q.id}" data-val="${escapeAttr(opt)}">
              <input type="radio" name="${q.id}" value="${escapeAttr(opt)}" ${checked?'checked':''}>
              <span class="dot"></span>
              ${escapeHtml(opt)}
            </label>`;
        }

        function questionMarkup(q){
          const isVisible = isQuestionVisible(q);
          const reqStar = q.required ? '<span class="q-required">*</span>' : '';
          const hint = q.hint ? `<div class="q-hint">${escapeHtml(q.hint)}</div>` : '';
          let body = '';
          if(q.type==='radio'){
            body = `<div class="opt-grid">${q.options.map(o=>optionMarkup(q,o)).join('')}</div>`;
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

        function renderThanks(){
          host.innerHTML = `
            <div class="survey-card text-center">
              <div class="text-success fs-1 mb-3">
                <i class="bi bi-check-circle-fill" style="color: var(--green-deep)"></i>
              </div>
              <h1 class="section-title">Merci pour votre contribution !</h1>
              <p class="section-desc">Votre voix compte et participe directement à construire un cadre de travail plus épanouissant chez Yako Africa.</p>
              <div class="d-flex justify-content-center gap-3 mt-4">
                <button class="btn-custom-ghost" id="downloadBtn"><i class="bi bi-download me-2"></i> Télécharger mes réponses (JSON)</button>
              </div>
            </div>`;
          document.getElementById('downloadBtn').onclick = downloadOwnJSON;
        }

        function evaluateDependencies(currentStep){
          currentStep.questions.forEach(q => {
            const wrap = document.getElementById('wrap-' + q.id);
            if(wrap){
              if(isQuestionVisible(q)){
                wrap.style.display = 'block';
              } else {
                wrap.style.display = 'none';
                delete state.answers[q.id]; // Nettoie la réponse si masquée
                wrap.classList.remove('invalid');
              }
            }
          });
        }

        function renderQuestionStep(step){
          host.innerHTML = `
            <div class="survey-card">
              <div class="eyebrow">${escapeHtml(step.eyebrow)}</div>
              <h1 class="section-title">${escapeHtml(step.title)}</h1>
              ${step.desc ? `<p class="section-desc">${escapeHtml(step.desc)}</p>` : ''}
              <div id="qList">${step.questions.map(questionMarkup).join('')}</div>
              <div class="d-flex justify-content-between align-items-center mt-5">
                <button class="btn-custom-ghost" id="backBtn" ${state.current===0?'disabled':''}>Retour</button>
                <button class="btn-custom-primary" id="nextBtn">${state.current===steps.length-2 ? 'Envoyer mes réponses' : 'Suivant'}</button>
              </div>
            </div>`;

          host.querySelectorAll('.opt').forEach(el=>{
            el.addEventListener('click', ()=>{
              const qid = el.getAttribute('data-qid');
              const val = el.getAttribute('data-val');
              state.answers[qid] = val;
              host.querySelectorAll(`.opt[data-qid="${qid}"]`).forEach(o=>o.classList.remove('checked'));
              el.classList.add('checked');
              document.getElementById('wrap-'+qid).classList.remove('invalid');
              evaluateDependencies(step);
            });
          });
          host.querySelectorAll('textarea').forEach(el=>{
            el.addEventListener('input', ()=>{
              const qid = el.getAttribute('data-qid');
              state.answers[qid] = el.value;
              if(el.value.trim()) document.getElementById('wrap-'+qid).classList.remove('invalid');
            });
          });

          document.getElementById('backBtn').onclick = ()=>goTo(state.current-1);
          document.getElementById('nextBtn').onclick = async ()=>{
            if(!validateStep(step)) return;
            const isLastQuestionStep = state.current === steps.length-2;
            if(isLastQuestionStep){
              const ok = await submitResponses();
              if(!ok) return;
            }
            goTo(state.current+1);
          };
        }

        function validateStep(step){
          let ok = true;
          let firstInvalid = null;
          step.questions.forEach(q=>{
            if(!isQuestionVisible(q) || !q.required) return;
            const val = state.answers[q.id];
            const wrap = document.getElementById('wrap-'+q.id);
            const missing = !val || !String(val).trim();
            wrap.classList.toggle('invalid', missing);
            if(missing){ ok = false; if(!firstInvalid) firstInvalid = wrap; }
          });
          if(firstInvalid) firstInvalid.scrollIntoView({behavior:'smooth', block:'center'});
          return ok;
        }

        function goTo(idx){
          state.current = idx;
          renderSurveyStep();
          window.scrollTo({top:0, behavior:'smooth'});
        }

        function renderSurveyStep(){
          const step = steps[state.current];
          updateChrome();
          if(step.type==='thanks') renderThanks();
          else renderQuestionStep(step);
        }

        async function submitResponses(){
          const nextBtn = document.getElementById('nextBtn');
          const originalLabel = nextBtn.textContent;
          nextBtn.disabled = true;
          nextBtn.textContent = 'Envoi en cours…';

          const id = (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : ('r-' + Date.now() + '-' + Math.random().toString(36).slice(2));
          const payload = { id, submittedAt: new Date().toISOString(), answers: { ...state.answers } };

          try{
            if(window.storage) {
                const result = await window.storage.set('responses:' + id, JSON.stringify(payload), true);
                if(!result) throw new Error('Écriture refusée');
            } else {
                localStorage.setItem('responses_' + id, JSON.stringify(payload));
            }
            state.lastSubmissionId = id;
            return true;
          }catch(err){
            nextBtn.disabled = false;
            nextBtn.textContent = originalLabel;
            alert("Une erreur est survenue lors de l'envoi de vos réponses. Réessayez.");
            return false;
          }
        }

        function downloadOwnJSON(){
          const blob = new Blob([JSON.stringify(state.answers, null, 2)], {type:'application/json'});
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url; a.download = 'mes-reponses-barometre-yako-africa.json';
          document.body.appendChild(a); a.click(); document.body.removeChild(a);
          URL.revokeObjectURL(url);
        }

        /* ---------------------------------------------------------------
           ESPACE ADMINISTRATEUR INTERNE 
        --------------------------------------------------------------- */
        let adminAuthed = false;
        let adminFilters = { q3:'all', q2:'all', q4:'all' };
        let adminHeadcount = null;

        const KPI_DEFS = [
          { id:'q18', title:'Satisfaction globale', positive:['Très satisfait(e)','Satisfait(e)'] },
          { id:'q20', title:'Recommandation de l’entreprise', positive:['Oui, sans hésiter','Oui, probablement'] },
          { id:'q5', title:'Ambiance d’équipe positive', positive:['Très bonne','Bonne'] },
          { id:'q9', title:'Soutien perçu du manager', positive:['Toujours','Souvent'] },
          { id:'q15', title:'Reconnaissance perçue', positive:['Oui','Partiellement'] },
          { id:'q16', title:'Équilibre vie pro/perso', positive:['Oui, très bien','Assez bien'] },
        ];

        function renderAdminGate(){
          if(stepCounter) stepCounter.textContent = 'Espace admin';
          if(adminAuthed){ renderAdminDashboard(); return; }
          host.innerHTML = `
            <div class="survey-card text-center" style="max-width:440px; margin:0 auto;">
              <div class="eyebrow text-danger">Accès restreint</div>
              <h1 class="section-title">Espace administrateur</h1>
              <p class="section-desc">Entrez le mot de passe pour consulter les résultats.</p>
              <input type="password" id="adminPass" class="form-control mb-3 text-center" placeholder="Mot de passe" autofocus>
              <div class="text-danger small mb-3" id="adminError" style="display:none;"><i class="bi bi-x-circle-fill"></i> Mot de passe incorrect.</div>
              <div class="d-flex justify-content-center gap-2">
                <button class="btn-custom-ghost" id="backToSurvey">Retour</button>
                <button class="btn-custom-primary" id="adminSubmit">Accéder</button>
              </div>
            </div>`;
          const input = document.getElementById('adminPass');
          const tryLogin = ()=>{
            if(input.value === ADMIN_PASSWORD){
              adminAuthed = true;
              renderAdminDashboard();
            } else {
              document.getElementById('adminError').style.display = 'block';
            }
          };
          document.getElementById('adminSubmit').onclick = tryLogin;
          input.addEventListener('keydown', e=>{ if(e.key==='Enter') tryLogin(); });
          document.getElementById('backToSurvey').onclick = ()=>{ location.hash = ''; };
        }

        async function renderAdminDashboard(){
          if(stepCounter) stepCounter.textContent = 'Espace admin';
          host.innerHTML = `
            <div class="survey-card">
              <div class="eyebrow">Espace de contrôle</div>
              <h1 class="section-title">Résultats du baromètre</h1>
              <p class="text-muted small" id="adminStatus">Chargement des réponses…</p>
              <div id="adminBody"></div>
            </div>`;

          try{
            let results = [];
            if(window.storage) {
                const list = await window.storage.list('responses:', true);
                const keys = (list && list.keys) || [];
                for(const k of keys){
                  const r = await window.storage.get(k, true);
                  if(r && r.value) results.push(JSON.parse(r.value));
                }
            } else {
                for (let i = 0; i < localStorage.length; i++) {
                    const key = localStorage.key(i);
                    if(key.startsWith('responses_')) {
                        results.push(JSON.parse(localStorage.getItem(key)));
                    }
                }
            }
            results.sort((a,b)=> new Date(b.submittedAt) - new Date(a.submittedAt));
            document.getElementById('adminStatus').textContent = '';
            renderAdminBody(results);
          }catch(err){
            document.getElementById('adminStatus').textContent = "Erreur lors du chargement des données.";
          }
        }

        function computeStats(results){
          const stats = {};
          contentSteps.forEach(step=>{
            step.questions.forEach(q=>{
              if(q.type==='radio'){
                stats[q.id] = { label:q.label, options:{} };
                q.options.forEach(o=> stats[q.id].options[o] = 0);
              }
            });
          });
          results.forEach(r=>{
            Object.entries(r.answers || {}).forEach(([qid,val])=>{
              if(stats[qid] && Object.prototype.hasOwnProperty.call(stats[qid].options, val)){
                stats[qid].options[val]++;
              }
            });
          });
          return stats;
        }

        function computeKPI(results, def){
          const answered = results.map(r=> (r.answers||{})[def.id]).filter(v=> v && String(v).trim());
          if(!answered.length) return { pct:null, n:0 };
          const positiveCount = answered.filter(v=> def.positive.includes(v)).length;
          return { pct: Math.round((positiveCount/answered.length)*100), n: answered.length };
        }

        function applyAdminFilters(allResults){
          return allResults.filter(r=>{
            const a = r.answers || {};
            if(adminFilters.q3 !== 'all' && a.q3 !== adminFilters.q3) return false;
            if(adminFilters.q2 !== 'all' && a.q2 !== adminFilters.q2) return false;
            if(adminFilters.q4 !== 'all' && a.q4 !== adminFilters.q4) return false;
            return true;
          });
        }

        function renderAdminBody(allResults){
          const generalQs = steps.find(s=>s.id==='general').questions;
          const q3 = generalQs.find(q=>q.id==='q3');
          const q2 = generalQs.find(q=>q.id==='q2');
          const q4 = generalQs.find(q=>q.id==='q4');
          const filtered = applyAdminFilters(allResults);
          const stats = computeStats(filtered);
          const anyFilterActive = Object.values(adminFilters).some(v=> v !== 'all');
          const body = document.getElementById('adminBody');

          const buildOpts = (q, current)=> ['<option value="all">Toutes / tous</option>']
            .concat(q.options.map(o=>`<option value="${escapeAttr(o)}" ${current===o?'selected':''}>${escapeHtml(o)}</option>`))
            .join('');

          let html = `
            <div class="row g-2 mb-4">
              <div class="col-md-4">
                <select class="form-select form-select-sm" id="filterQ3">${buildOpts(q3, adminFilters.q3).replace('Toutes / tous','Toutes les directions')}</select>
              </div>
              <div class="col-md-4">
                <select class="form-select form-select-sm" id="filterQ2">${buildOpts(q2, adminFilters.q2).replace('Toutes / tous','Toutes les catégories')}</select>
              </div>
              <div class="col-md-4">
                <select class="form-select form-select-sm" id="filterQ4">${buildOpts(q4, adminFilters.q4).replace('Toutes / tous',"Toute ancienneté")}</select>
              </div>
              ${anyFilterActive ? `<div class="col-12 text-end"><button class="btn btn-sm btn-link text-danger p-0" id="resetFiltersBtn">Réinitialiser les filtres</button></div>` : ''}
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <button class="btn btn-sm btn-light border" id="refreshBtn"><i class="bi bi-arrow-clockwise"></i> Actualiser</button>
                <button class="btn btn-sm btn-light border" id="exportJsonBtn"><i class="bi bi-filetype-json"></i> JSON</button>
                <button class="btn btn-sm btn-light border" id="exportExcelBtn"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                <button class="btn btn-sm btn-outline-danger ms-auto" id="logoutBtn">Déconnexion</button>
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
                    <div class="kpi-num ${adminHeadcount ? '' : 'text-muted'}">${adminHeadcount ? Math.min(100, Math.round((filtered.length/adminHeadcount)*100)) + '%' : '—'}</div>
                    <div class="kpi-title">Participation</div>
                    <input type="number" min="0" id="headcountInput" class="form-control form-control-sm mt-1 text-center mx-auto" style="max-width:80px;" value="${adminHeadcount || ''}" placeholder="Eff.">
                </div>
              </div>
              ${KPI_DEFS.map(def=>{
                const k = computeKPI(filtered, def);
                return `<div class="col-6 col-md-4">
                  <div class="kpi-card text-center">
                    <div class="kpi-num ${k.pct===null?'text-muted':''}">${k.pct===null ? 'n/d' : k.pct+'%'}</div>
                    <div class="kpi-title text-truncate">${escapeHtml(def.title)}</div>
                  </div>
                </div>`;
              }).join('')}
            </div>`;

          if(filtered.length === 0){
            html += `<p class="text-center text-muted py-4">Aucune réponse trouvée avec les filtres sélectionnés.</p>`;
          } else {
            contentSteps.forEach(step=>{
              html += `<h5 class="mt-4 border-bottom pb-2 text-primary" style="font-family:'Fraunces', serif;">${escapeHtml(step.title)}</h5>`;
              step.questions.forEach(q=>{
                if(q.type==='radio'){
                  const s = stats[q.id];
                  if (!s) return;
                  const total = Object.values(s.options).reduce((a,b)=>a+b,0) || 1;
                  html += `<div class="mb-3"><p class="fw-bold small mb-1">${escapeHtml(s.label)}</p>`;
                  Object.entries(s.options).forEach(([opt,count])=>{
                    const pct = Math.round((count/total)*100);
                    html += `
                      <div class="d-flex align-items-center mb-1 small text-muted">
                        <div style="width: 180px;" class="text-truncate">${escapeHtml(opt)}</div>
                        <div class="flex-grow-1 mx-2">
                           <div class="stat-bar-track"><div class="stat-bar-fill" style="width:${pct}%"></div></div>
                        </div>
                        <div style="width: 70px;" class="text-end fw-bold">${count} (${pct}%)</div>
                      </div>`;
                  });
                  html += `</div>`;
                } else {
                  const answers = filtered.map(r=> (r.answers||{})[q.id]).filter(v=> v && String(v).trim());
                  html += `<div class="mb-3"><p class="fw-bold small mb-1">${escapeHtml(q.label)} <span class="badge bg-secondary">${answers.length}</span></p>`;
                  html += answers.length
                    ? `<div class="text-answers">${answers.map(a=>`<div class="text-answer">${escapeHtml(a)}</div>`).join('')}</div>`
                    : `<p class="text-muted small">Aucun commentaire.</p>`;
                  html += `</div>`;
                }
              });
            });
          }

          body.innerHTML = html;

          // Event Listeners Admin
          document.getElementById('filterQ3').onchange = (e)=>{ adminFilters.q3 = e.target.value; renderAdminBody(allResults); };
          document.getElementById('filterQ2').onchange = (e)=>{ adminFilters.q2 = e.target.value; renderAdminBody(allResults); };
          document.getElementById('filterQ4').onchange = (e)=>{ adminFilters.q4 = e.target.value; renderAdminBody(allResults); };
          const resetBtn = document.getElementById('resetFiltersBtn');
          if(resetBtn) resetBtn.onclick = ()=>{ adminFilters = { q3:'all', q2:'all', q4:'all' }; renderAdminBody(allResults); };
          document.getElementById('headcountInput').onchange = (e)=>{
            const v = parseInt(e.target.value, 10);
            adminHeadcount = (v > 0) ? v : null;
            renderAdminBody(allResults);
          };
          document.getElementById('refreshBtn').onclick = ()=> renderAdminDashboard();
          document.getElementById('exportJsonBtn').onclick = ()=> exportResponsesJSON(filtered, anyFilterActive);
          document.getElementById('exportExcelBtn').onclick = ()=> exportResponsesExcel(filtered, anyFilterActive);
          document.getElementById('logoutBtn').onclick = ()=>{ adminAuthed = false; location.hash = ''; };
        }

        function exportResponsesJSON(results, filtered){
          const blob = new Blob([JSON.stringify(results, null, 2)], {type:'application/json'});
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url; a.download = filtered ? 'barometre-yako-reponses-filtrees.json' : 'barometre-yako-toutes-les-reponses.json';
          document.body.appendChild(a); a.click(); document.body.removeChild(a);
          URL.revokeObjectURL(url);
        }

        function exportResponsesExcel(results, filtered){
          if(typeof XLSX === 'undefined'){
            alert("Erreur de chargement de l'export Excel.");
            return;
          }
          const allQuestions = contentSteps.flatMap(s=>s.questions);
          const header = ['ID', 'Date d’envoi', ...allQuestions.map(q=>q.label)];
          const rows = results.map(r=>{
            const d = new Date(r.submittedAt);
            return [r.id, isNaN(d) ? '' : d.toLocaleString('fr-FR'), ...allQuestions.map(q=> (r.answers||{})[q.id] || '')];
          });
          const wsData = XLSX.utils.aoa_to_sheet([header, ...rows]);
          const wb = XLSX.utils.book_new();
          XLSX.utils.book_append_sheet(wb, wsData, 'Réponses');
          XLSX.writeFile(wb, filtered ? 'barometre-yako-reponses-filtrees.xlsx' : 'barometre-yako-toutes-les-reponses.xlsx');
        }

        function route(){
          if(location.hash === '#admin'){
            if(progressTrack) progressTrack.style.display = 'none';
            renderAdminGate();
          } else {
            if(progressTrack) progressTrack.style.display = '';
            renderSurveyStep();
          }
        }
        window.addEventListener('hashchange', route);
        route();

        function escapeHtml(str){
          return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }
        function escapeAttr(str){ return escapeHtml(str); }
    </script>
</body>

</html>