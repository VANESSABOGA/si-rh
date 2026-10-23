@props(['icon' => 'inbox', 'title' => 'Aucune donnée', 'message' => null])

<div class="ci-empty">
    <i class="bi bi-{{ $icon }}"></i>
    <p>{{ $title }}</p>
    @if($message) <small>{{ $message }}</small> @endif
    {{ $slot }}
</div>
