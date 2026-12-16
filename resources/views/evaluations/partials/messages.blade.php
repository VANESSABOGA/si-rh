@if (session('success'))
    <div class="alert alert-success d-flex align-items-start gap-2"><i class="bx bx-check-circle fs-5"></i><div>{{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="alert alert-danger d-flex align-items-start gap-2"><i class="bx bx-error-circle fs-5"></i><div>{{ session('error') }}</div></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1"><i class="bx bx-error-circle me-1"></i> Rien n'a été enregistré :</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif
