<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Espace administrateur — Baromètre Yako Africa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --green-deep: #0E3B2E; --green-mid: #1B5E44; --cream: #FBF8F1; --line: #D8DED6; }
        body { background: var(--cream); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .card-login { max-width: 420px; width: 100%; background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 36px; box-shadow: 0 12px 32px -18px rgba(14,59,46,.35); }
        .btn-primary-yako { background: var(--green-deep); border: none; font-weight: 600; }
        .btn-primary-yako:hover { background: var(--green-mid); }
    </style>
</head>

<body>
    <div class="card-login text-center">
        <div class="fs-1 text-danger mb-2"><i class="bi bi-shield-lock-fill"></i></div>
        <h1 class="h4 fw-bold" style="color: var(--green-deep);">Espace administrateur</h1>
        <p class="text-muted small mb-4">Entrez le mot de passe pour consulter les résultats du baromètre.</p>

        @if ($errors->any())
            <div class="alert alert-danger small py-2">{{ $errors->first('password') }}</div>
        @endif

        <form method="POST" action="{{ route('barometre.admin.login.attempt') }}">
            @csrf
            <input type="password" name="password" class="form-control mb-3 text-center" placeholder="Mot de passe" autofocus required>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('barometre.index') }}" class="btn btn-outline-secondary">Retour</a>
                <button type="submit" class="btn btn-primary-yako text-white">Accéder</button>
            </div>
        </form>
    </div>
</body>

</html>
