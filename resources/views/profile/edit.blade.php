@extends('layouts.main')

@section('title', 'Mon compte')

@section('content')
    <div class="page-content">
        <div class="sirh-page-head">
            <div>
                <h1 class="sirh-page-title">Mon compte</h1>
                <p class="sirh-page-subtitle">Nom affiché et mot de passe de connexion.</p>
            </div>
            <a href="{{ route('ficheAgent') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-id-card"></i> Ma fiche agent
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-3">
            {{-- Informations du compte --}}
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">Informations du compte</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="name" class="form-label">Nom affiché</label>
                                <input id="name" name="name" type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required autocomplete="name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label">Adresse email (identifiant)</label>
                                <input id="email" type="email" class="form-control" value="{{ $user->email }}" disabled>
                                <div class="form-text">Pour la modifier, adressez-vous au service RH.</div>
                            </div>

                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mot de passe --}}
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">Mot de passe</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Mot de passe actuel</label>
                                <input id="current_password" name="current_password" type="password"
                                    class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                    autocomplete="current-password" required>
                                @error('current_password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input id="password" name="password" type="password"
                                    class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                    autocomplete="new-password" required>
                                @error('password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">8 caractères minimum.</div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    class="form-control" autocomplete="new-password" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
