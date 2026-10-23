@props(['type' => 'info', 'icon' => null, 'dismissible' => false])

@php
    $icons = [
        'success' => 'check-circle-fill',
        'danger'  => 'exclamation-octagon-fill',
        'warning' => 'exclamation-triangle-fill',
        'info'    => 'info-circle-fill',
    ];
    $icon = $icon ?? ($icons[$type] ?? 'info-circle-fill');
@endphp

<div class="ci-alert ci-alert-{{ $type }}" role="alert">
    <i class="bi bi-{{ $icon }}"></i>
    <div class="flex-grow-1">{{ $slot }}</div>
    @if($dismissible)
        <button type="button" class="btn-close btn-close-sm" onclick="this.parentElement.remove()" aria-label="Fermer"></button>
    @endif
</div>
