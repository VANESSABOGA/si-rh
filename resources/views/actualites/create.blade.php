{{-- resources/views/actualites/create.blade.php --}}
@extends('layouts.main')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('actualites.index') }}" class="text-muted text-decoration-none small">
                    <i class="ri-arrow-left-line me-1"></i>
                    Retour aux actualités
                </a>
            </div>

            <h2 class="fw-bold mb-4">Publier une actualité</h2>

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('actualites.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                            <input type="text" name="titre" class="form-control" value="{{ old('titre') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contenu <span class="text-danger">*</span></label>
                            <textarea name="contenu" class="form-control" rows="6" required>{{ old('contenu') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Visibilité <span class="text-danger">*</span></label>
                            <select name="visibilite" class="form-select" required>
                                <option value="tous" selected>Tous les agents</option>
                                <option value="direction">Direction uniquement</option>
                                <option value="rh">Service RH uniquement</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image d'illustration</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Document joint</label>
                            <input type="file" name="fichier_joint" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                            <div class="form-text">PDF, image, Word ou Excel — 10 Mo maximum.</div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="ri-send-plane-line me-1"></i>
                            Publier l'actualité
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
