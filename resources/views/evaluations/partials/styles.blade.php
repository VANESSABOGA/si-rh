{{-- Styles communs du module Objectifs & Évaluation --}}
<style>
    :root { --ev-green: #033f1f; --ev-green-dark: #012411; --ev-gold: #F9B233; --ev-muted: #64748b; --ev-border: #e5e9ef; }
    .ev-entete { background: var(--ev-green-dark); border-radius: 14px; padding: 20px 24px; color: #fff; margin-bottom: 18px; border-bottom: 4px solid var(--ev-gold); }
    .ev-entete h4 { color: #fff; font-weight: 700; margin: 0 0 4px; }
    .ev-entete p { margin: 0; opacity: .82; font-size: 13px; }
    .ev-carte { background: #fff; border: 1px solid var(--ev-border); border-radius: 14px; margin-bottom: 18px; }
    .ev-carte > .ev-carte-entete { padding: 14px 18px; border-bottom: 1px solid var(--ev-border); display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap; }
    .ev-carte-entete h6 { margin: 0; color: var(--ev-green); font-weight: 700; font-size: .95rem; }
    .ev-carte-entete .ev-aide { font-size: 12px; color: var(--ev-muted); }
    .ev-carte > .ev-corps { padding: 16px 18px; }
    .ev-table { width: 100%; font-size: 13px; }
    .ev-table th { color: var(--ev-muted); font-weight: 600; font-size: 11.5px; text-transform: uppercase; letter-spacing: .03em; padding: 8px 6px; border-bottom: 1px solid var(--ev-border); white-space: nowrap; }
    .ev-table td { padding: 8px 6px; border-bottom: 1px solid #f1f4f2; vertical-align: top; }
    .ev-table tr:last-child td { border-bottom: 0; }
    .ev-table .form-control, .ev-table .form-select { font-size: 13px; }
    .ev-code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; font-weight: 600; color: var(--ev-green); background: rgba(3,63,31,.07); border-radius: 6px; padding: 2px 7px; white-space: nowrap; }
    .ev-badge { display: inline-flex; align-items: center; gap: .3rem; font-size: 11.5px; font-weight: 600; border-radius: 20px; padding: 3px 10px; white-space: nowrap; }
    .ev-ok { background: rgba(25,135,84,.1); color: #146c43; }
    .ev-ko { background: rgba(220,53,69,.1); color: #b02a37; }
    .ev-neutre { background: #eef1f4; color: #475569; }
    .ev-or { background: rgba(249,178,51,.18); color: #8a5a00; }
    .ev-entete .ev-badge { background: #fff; color: var(--ev-green-dark); }
    .ev-total { font-weight: 700; color: var(--ev-green); }
    .btn-ev { background: var(--ev-green); color: #fff; border-radius: 8px; font-size: 13px; padding: 6px 14px; }
    .btn-ev:hover { background: var(--ev-green-dark); color: #fff; }
    .ev-note { font-size: 12px; color: var(--ev-muted); }
    .ev-pourcent { max-width: 110px; }
    .ev-sommaire a { font-size: 13px; text-decoration: none; color: var(--ev-green); margin-right: 14px; white-space: nowrap; }
</style>
