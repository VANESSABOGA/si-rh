@extends('layouts.main')

@section('content')
    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-soft: rgba(3, 63, 31, 0.07);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
        }

        .rh-page-title { color: var(--rh-primary); font-weight: 700; }

        .rh-viewer-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;
            padding: 1.1rem 1.5rem;
            border-radius: 14px 14px 0 0;
            color: #fff;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
        }
        .rh-viewer-title { display: flex; align-items: center; gap: .75rem; min-width: 0; }
        .rh-viewer-icon {
            width: 42px; height: 42px; border-radius: 11px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
            background: var(--rh-gold); color: var(--rh-primary);
        }
        .rh-viewer-title h1 { margin: 0; font-size: 1.1rem; font-weight: 700; color: #fff; }
        .rh-viewer-title small { color: rgba(255, 255, 255, .7); }

        .rh-btn-gold {
            background: var(--rh-gold); color: var(--rh-primary);
            border: 1px solid var(--rh-gold); font-weight: 600; transition: all .2s ease;
        }
        .rh-btn-gold:hover { background: var(--rh-gold-hover); border-color: var(--rh-gold-hover); color: var(--rh-primary); }
        .rh-btn-light {
            background: rgba(255, 255, 255, .12); color: #fff;
            border: 1px solid rgba(255, 255, 255, .35); font-weight: 600;
        }
        .rh-btn-light:hover { background: rgba(255, 255, 255, .22); color: #fff; }

        /* Navigation entre documents */
        .rh-doc-tabs {
            display: flex; gap: .5rem; overflow-x: auto; padding: .75rem 1.25rem;
            background: #f8fafc; border: 1px solid var(--rh-border); border-top: none;
        }
        .rh-doc-tab {
            display: inline-flex; align-items: center; gap: .4rem; white-space: nowrap;
            padding: .45rem .9rem; border-radius: 50rem;
            font-size: .82rem; font-weight: 600; text-decoration: none;
            color: var(--rh-primary); background: #fff; border: 1px solid var(--rh-border);
            transition: all .2s ease;
        }
        .rh-doc-tab:hover { border-color: var(--rh-gold); color: var(--rh-primary); }
        .rh-doc-tab.active { background: var(--rh-primary); border-color: var(--rh-primary); color: #fff; }
        .rh-doc-tab.active i { color: var(--rh-gold); }

        .rh-viewer-frame {
            border: 1px solid var(--rh-border); border-top: none;
            border-radius: 0 0 14px 14px; overflow: hidden; background: #e9edf1;
        }
        .rh-viewer-frame iframe { display: block; width: 100%; height: calc(100vh - 290px); min-height: 560px; border: 0; }

        /* Repli mobile : les navigateurs mobiles n'affichent pas les PDF en iframe */
        .rh-viewer-fallback { display: none; padding: 2.5rem 1.5rem; text-align: center; background: #fff; }
        .rh-viewer-fallback i.big { font-size: 3rem; color: var(--rh-gold); }
        @media (max-width: 767px) {
            .rh-viewer-frame iframe { display: none; }
            .rh-viewer-fallback { display: block; }
            .rh-viewer-bar { padding: 1rem; }
        }
    </style>

    <div class="page-content">

        {{-- Breadcrumb --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 rh-page-title">Documents</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('documents.index') }}" class="text-decoration-none" style="color: var(--rh-primary);">Base documentaire</a>
                        </li>
                        <li class="breadcrumb-item active text-muted">{{ $document['titre'] }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Barre titre + actions --}}
        <div class="rh-viewer-bar">
            <div class="rh-viewer-title">
                <span class="rh-viewer-icon"><i class="bx {{ $document['icone'] }}"></i></span>
                <div class="min-w-0">
                    <h1>{{ $document['titre'] }}</h1>
                    <small>{{ $document['description'] }}</small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('documents.fichier', $document['slug']) }}" target="_blank" rel="noopener"
                    class="btn btn-sm rh-btn-light px-3 py-2 rounded-3">
                    <i class="bx bx-link-external me-1"></i> Nouvel onglet
                </a>
                <a href="{{ route('documents.telecharger', $document['slug']) }}"
                    class="btn btn-sm rh-btn-gold px-3 py-2 rounded-3">
                    <i class="bx bx-download me-1"></i> Télécharger
                </a>
                <a href="{{ route('documents.index') }}" class="btn btn-sm rh-btn-light px-3 py-2 rounded-3">
                    <i class="bx bx-arrow-back me-1"></i> Retour
                </a>
            </div>
        </div>

        {{-- Navigation entre documents --}}
        <div class="rh-doc-tabs">
            @foreach ($documents as $slug => $doc)
                <a href="{{ route('documents.show', $slug) }}"
                    class="rh-doc-tab {{ $slug === $document['slug'] ? 'active' : '' }}">
                    <i class="bx {{ $doc['icone'] }}"></i> {{ $doc['titre'] }}
                </a>
            @endforeach
        </div>

        {{-- Lecteur PDF --}}
        <div class="rh-viewer-frame">
            <iframe src="{{ route('documents.fichier', $document['slug']) }}#toolbar=1&view=FitH"
                title="{{ $document['titre'] }}"></iframe>

            <div class="rh-viewer-fallback">
                <i class="bx bxs-file-pdf big"></i>
                <p class="fw-semibold mt-2 mb-1" style="color: var(--rh-primary);">{{ $document['titre'] }}</p>
                <p class="text-muted fs-7 mb-3">L'aperçu n'est pas disponible sur mobile. Ouvrez le document dans un nouvel onglet.</p>
                <a href="{{ route('documents.fichier', $document['slug']) }}" target="_blank" rel="noopener"
                    class="btn rh-btn-gold px-4 py-2 rounded-3">
                    <i class="bx bx-link-external me-1"></i> Ouvrir le document
                </a>
            </div>
        </div>
    </div>
@endsection
