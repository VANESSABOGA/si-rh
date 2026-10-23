@props(['type' => 'info', 'icon' => null, 'size' => null])

@php
    $classes = 'ci-badge ci-badge-' . $type;
    if ($size) $classes .= ' ci-badge-' . $size;
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon) <i class="bi bi-{{ $icon }}"></i> @endif
    {{ $slot }}
</span>
